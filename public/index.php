<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

$route = strtolower(trim($_GET['route'] ?? 'home'));
$route = preg_replace('/[^a-z0-9\-_\/]/', '', $route);

switch ($route) {
    case 'home':
        require __DIR__ . '/../app/controllers/HomeController.php';
        (new HomeController($pdo))->index();
        break;
    case 'dashboard':
        require __DIR__ . '/../app/controllers/HomeController.php';
        (new HomeController($pdo))->dashboard();
        break;
    case 'contact':
        require __DIR__ . '/../app/controllers/ContactController.php';
        (new ContactController())->index();
        break;
    case 'register':
        require __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController($pdo))->register();
        break;
    case 'login':
        require __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController($pdo))->login();
        break;
    case 'google-auth':
        require __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController($pdo))->googleAuth();
        break;
    case 'google-callback':
        require __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController($pdo))->googleCallback();
        break;
    case 'logout':
        require __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController($pdo))->logout();
        break;
    case 'outfits':
        require __DIR__ . '/../app/controllers/HomeController.php';
        (new HomeController($pdo))->outfits();
        break;
    case 'outfit-create':
        require __DIR__ . '/../app/controllers/OutfitController.php';
        (new OutfitController($pdo))->create();
        break;
    case 'outfit-edit':
        require __DIR__ . '/../app/controllers/OutfitController.php';
        (new OutfitController($pdo))->edit();
        break;
    case 'outfit-delete':
        require __DIR__ . '/../app/controllers/OutfitController.php';
        (new OutfitController($pdo))->delete();
        break;
    case 'rentals':
        require __DIR__ . '/../app/controllers/RentalController.php';
        (new RentalController($pdo))->index();
        break;
    case 'rental-create':
        require __DIR__ . '/../app/controllers/RentalController.php';
        (new RentalController($pdo))->create();
        break;
    case 'rental-edit':
        require __DIR__ . '/../app/controllers/RentalController.php';
        (new RentalController($pdo))->edit();
        break;
    case 'rental-delete':
        require __DIR__ . '/../app/controllers/RentalController.php';
        (new RentalController($pdo))->delete();
        break;
    case 'payments':
        require __DIR__ . '/../app/controllers/PaymentController.php';
        (new PaymentController($pdo))->index();
        break;
    case 'payment-create':
        require __DIR__ . '/../app/controllers/PaymentController.php';
        (new PaymentController($pdo))->create();
        break;
    case 'payment-edit':
        require __DIR__ . '/../app/controllers/PaymentController.php';
        (new PaymentController($pdo))->edit();
        break;
    case 'payment-delete':
        require __DIR__ . '/../app/controllers/PaymentController.php';
        (new PaymentController($pdo))->delete();
        break;
    case 'users':
        require __DIR__ . '/../app/controllers/UserController.php';
        (new UserController($pdo))->index();
        break;
    case 'user-create':
        require __DIR__ . '/../app/controllers/UserController.php';
        (new UserController($pdo))->create();
        break;
    case 'user-edit':
        require __DIR__ . '/../app/controllers/UserController.php';
        (new UserController($pdo))->edit();
        break;
    case 'user-delete':
        require __DIR__ . '/../app/controllers/UserController.php';
        (new UserController($pdo))->delete();
        break;
    case 'api/outfits':
        require __DIR__ . '/../app/controllers/ApiController.php';
        (new ApiController($pdo))->outfits();
        break;
    default:
        http_response_code(404);
        require __DIR__ . '/../app/views/layout/header.php';
        echo '<main class="container"><h1>404 - Page not found</h1></main>';
        require __DIR__ . '/../app/views/layout/footer.php';
}
