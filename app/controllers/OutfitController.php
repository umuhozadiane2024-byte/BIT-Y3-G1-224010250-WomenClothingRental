<?php
class OutfitController
{
    public function __construct(private PDO $pdo) {}

    public function create(): void
    {
        require_admin();
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf()) $errors[] = 'Invalid security token.';
            $name = trim($_POST['name'] ?? '');
            $size = trim($_POST['size'] ?? '');
            $color = trim($_POST['color'] ?? '');
            $price = filter_var($_POST['rental_price'] ?? '', FILTER_VALIDATE_FLOAT);
            $imageUrl = trim($_POST['image_url'] ?? '');
            $available = isset($_POST['available']) ? 1 : 0;
            if ($name === '' || strlen($name) > 150) $errors[] = 'Name is required.';
            if (!in_array($size, ['XS','S','M','L','XL','XXL'], true)) $errors[] = 'Valid size required.';
            if ($color === '' || strlen($color) > 50) $errors[] = 'Color is required.';
            if ($price === false || $price < 0) $errors[] = 'Valid price required.';
            if (!$this->isValidImageUrl($imageUrl)) $errors[] = 'Use a local image path or a valid HTTP(S) image URL.';
            if (!$errors) {
                $stmt = $this->pdo->prepare('INSERT INTO outfits (name,size,color,rental_price,available,image_url) VALUES (?,?,?,?,?,?)');
                $stmt->execute([$name,$size,$color,$price,$available,$imageUrl]);
                flash('success','Outfit created.');
                redirect('home#outfit-catalog');
            }
        }
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/outfits/form.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    public function edit(): void
    {
        require_admin();
        $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
        $stmt = $this->pdo->prepare('SELECT * FROM outfits WHERE outfit_id = ?');
        $stmt->execute([$id]);
        $outfit = $stmt->fetch();
        if (!$outfit) redirect('home#outfit-catalog');
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf()) $errors[] = 'Invalid security token.';
            $name = trim($_POST['name'] ?? '');
            $size = trim($_POST['size'] ?? '');
            $color = trim($_POST['color'] ?? '');
            $price = filter_var($_POST['rental_price'] ?? '', FILTER_VALIDATE_FLOAT);
            $imageUrl = trim($_POST['image_url'] ?? '');
            $available = isset($_POST['available']) ? 1 : 0;
            if ($name === '' || !in_array($size, ['XS','S','M','L','XL','XXL'], true) || $color === '' || $price === false || $price < 0) $errors[] = 'Please provide valid outfit details.';
            if (!$this->isValidImageUrl($imageUrl)) $errors[] = 'Use a local image path or a valid HTTP(S) image URL.';
            if (!$errors) {
                $update = $this->pdo->prepare('UPDATE outfits SET name=?,size=?,color=?,rental_price=?,available=?,image_url=? WHERE outfit_id=?');
                $update->execute([$name,$size,$color,$price,$available,$imageUrl,$id]);
                flash('success','Outfit updated.');
                redirect('home#outfit-catalog');
            }
        }
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/outfits/form.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    private function isValidImageUrl(string $imageUrl): bool
    {
        if (preg_match('#^assets/images/[A-Za-z0-9._/-]+$#', $imageUrl)) return true;
        if (!filter_var($imageUrl, FILTER_VALIDATE_URL)) return false;
        return in_array(strtolower((string) parse_url($imageUrl, PHP_URL_SCHEME)), ['http', 'https'], true);
    }

    public function delete(): void
    {
        require_admin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) redirect('home#outfit-catalog');
        $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
        try {
            $stmt = $this->pdo->prepare('DELETE FROM outfits WHERE outfit_id = ?');
            $stmt->execute([$id]);
            flash('success','Outfit deleted.');
        } catch (PDOException $e) {
            flash('error','Outfit cannot be deleted because it is used by rentals.');
        }
        redirect('home#outfit-catalog');
    }
}
