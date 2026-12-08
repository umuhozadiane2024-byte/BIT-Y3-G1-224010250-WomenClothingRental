<?php
class AuthController
{
    public function __construct(private PDO $pdo) {}

    public function register(): void
    {
        $errors = [];
        $username = '';
        $email = '';
        $googleEnabled = $this->googleEnabled();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf()) $errors[] = 'Invalid security token.';
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) $errors[] = 'Username must be 3-50 letters, numbers, or underscores.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
            if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
            if (!$errors) {
                $check = $this->pdo->prepare('SELECT user_id FROM users WHERE email = ? OR username = ?');
                $check->execute([$email, $username]);
                if ($check->fetch()) $errors[] = 'Username or email already exists.';
                else {
                    $stmt = $this->pdo->prepare('INSERT INTO users (username,email,password_hash,role) VALUES (?,?,?,\'customer\')');
                    $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
                    flash('success', 'Registration successful. Please log in.');
                    redirect('login');
                }
            }
        }
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/auth/register.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    public function login(): void
    {
        $errors = [];
        $accountNotFound = false;
        $identifier = '';
        $googleEnabled = $this->googleEnabled();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf()) $errors[] = 'Invalid security token.';
            $identifier = trim($_POST['identifier'] ?? '');
            $password = $_POST['password'] ?? '';
            if ($identifier === '' || $password === '') $errors[] = 'Enter your email or username and password.';
            if (!$errors) {
                $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ? OR username = ?');
                $stmt->execute([$identifier, $identifier]);
                $user = $stmt->fetch();
                if (!$user) $accountNotFound = true;
                elseif (!password_verify($password, $user['password_hash'])) $errors[] = 'Invalid email/username or password.';
                else $this->startUserSession($user);
            }
        }
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/auth/login.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    public function googleAuth(): void
    {
        $config = $this->googleConfig();
        if (!$this->hasGoogleConfig($config)) {
            flash('error', 'Google sign-in is not configured yet. You can continue with email.');
            redirect('login');
        }

        $state = $this->base64UrlEncode(random_bytes(32));
        $verifier = $this->base64UrlEncode(random_bytes(32));
        $_SESSION['google_oauth'] = [
            'state' => $state,
            'verifier' => $verifier,
            'created_at' => time(),
        ];

        $query = http_build_query([
            'client_id' => $config['client_id'],
            'redirect_uri' => $config['redirect_uri'],
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'code_challenge' => $this->base64UrlEncode(hash('sha256', $verifier, true)),
            'code_challenge_method' => 'S256',
            'prompt' => 'select_account',
        ]);
        header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $query);
        exit;
    }

    public function googleCallback(): void
    {
        $config = $this->googleConfig();
        $oauth = $_SESSION['google_oauth'] ?? null;
        unset($_SESSION['google_oauth']);

        $state = $_GET['state'] ?? '';
        if (
            !$this->hasGoogleConfig($config)
            || !is_array($oauth)
            || !isset($oauth['state'], $oauth['verifier'], $oauth['created_at'])
            || !is_string($state)
            || !hash_equals((string) $oauth['state'], $state)
            || time() - (int) $oauth['created_at'] > 600
        ) {
            flash('error', 'Google sign-in could not be verified. Please try again or continue with email.');
            redirect('login');
        }

        if (isset($_GET['error']) || !isset($_GET['code']) || !is_string($_GET['code'])) {
            flash('error', 'Google sign-in was cancelled or could not be completed.');
            redirect('login');
        }

        try {
            $token = $this->googleRequest('https://oauth2.googleapis.com/token', [
                'code' => $_GET['code'],
                'client_id' => $config['client_id'],
                'client_secret' => $config['client_secret'],
                'redirect_uri' => $config['redirect_uri'],
                'grant_type' => 'authorization_code',
                'code_verifier' => $oauth['verifier'],
            ]);
            if (!isset($token['access_token']) || !is_string($token['access_token'])) {
                throw new RuntimeException('Google token response did not contain an access token.');
            }

            $profile = $this->googleRequest(
                'https://openidconnect.googleapis.com/v1/userinfo',
                null,
                $token['access_token']
            );
            $email = strtolower(trim((string) ($profile['email'] ?? '')));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || ($profile['email_verified'] ?? false) !== true) {
                throw new RuntimeException('Google did not return a verified email address.');
            }

            $stmt = $this->pdo->prepare('SELECT user_id, username, role FROM users WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && $user['role'] !== 'customer') {
                flash('error', 'Admin accounts must sign in with email and password.');
                redirect('login');
            }

            if (!$user) {
                $username = $this->createGoogleUsername($profile, $email);
                $password = bin2hex(random_bytes(32));
                $stmt = $this->pdo->prepare(
                    'INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, \'customer\')'
                );
                $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $user = [
                    'user_id' => (int) $this->pdo->lastInsertId(),
                    'username' => $username,
                    'role' => 'customer',
                ];
            }

            $this->startUserSession($user);
        } catch (RuntimeException $exception) {
            error_log('Google sign-in failed: ' . $exception->getMessage());
            flash('error', 'Google sign-in could not be completed. Please try again or continue with email.');
            redirect('login');
        }
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('login');
    }

    private function googleConfig(): array
    {
        return require __DIR__ . '/../../config/google.php';
    }

    private function googleEnabled(): bool
    {
        return $this->hasGoogleConfig($this->googleConfig());
    }

    private function hasGoogleConfig(array $config): bool
    {
        return function_exists('curl_init')
            && !empty($config['client_id'])
            && !empty($config['client_secret'])
            && !empty($config['redirect_uri']);
    }

    private function googleRequest(string $url, ?array $postData = null, ?string $accessToken = null): array
    {
        $handle = curl_init($url);
        if ($handle === false) {
            throw new RuntimeException('Could not initialize the Google request.');
        }

        $headers = ['Accept: application/json'];
        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ];
        if ($postData !== null) {
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = http_build_query($postData);
        }
        if ($accessToken !== null) {
            $headers[] = 'Authorization: Bearer ' . $accessToken;
        }
        $options[CURLOPT_HTTPHEADER] = $headers;

        if (!curl_setopt_array($handle, $options)) {
            curl_close($handle);
            throw new RuntimeException('Could not configure the Google request.');
        }

        $response = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($handle);
        curl_close($handle);

        if ($response === false) {
            throw new RuntimeException('Google request failed: ' . $curlError);
        }
        $data = json_decode($response, true);
        if ($status < 200 || $status >= 300 || !is_array($data)) {
            throw new RuntimeException('Google returned an invalid response (HTTP ' . $status . ').');
        }

        return $data;
    }

    private function createGoogleUsername(array $profile, string $email): string
    {
        $source = (string) ($profile['given_name'] ?? $profile['name'] ?? strstr($email, '@', true));
        $base = trim((string) preg_replace('/[^A-Za-z0-9_]/', '_', $source), '_');
        if (strlen($base) < 3) {
            $base = 'customer';
        }

        $check = $this->pdo->prepare('SELECT user_id FROM users WHERE username = ?');
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $suffix = '_' . bin2hex(random_bytes(3));
            $username = substr($base, 0, 50 - strlen($suffix)) . $suffix;
            $check->execute([$username]);
            if (!$check->fetch()) {
                return $username;
            }
        }

        throw new RuntimeException('Could not create a unique customer username.');
    }

    private function startUserSession(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['user'] = [
            'user_id' => (int) $user['user_id'],
            'username' => $user['username'],
            'role' => $user['role'],
        ];
        redirect('home');
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
