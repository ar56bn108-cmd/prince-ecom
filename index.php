
<?php

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (empty($_SESSION['checkout_token'])) {
    $_SESSION['checkout_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/app/models/Product.php';
require_once __DIR__ . '/app/models/User.php';
require_once __DIR__ . '/app/models/Order.php';

require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/CartController.php';
require_once __DIR__ . '/app/controllers/OrderController.php';

$productModel = new Product($pdo);
$userModel = new User($pdo);
$orderModel = new Order($pdo);

$authController = new AuthController($userModel);
$cartController = new CartController($productModel);
$orderController = new OrderController($orderModel);

$products = $productModel->getAll();

$page = $_GET['page'] ?? 'home';

$pagesAvecProtection = [
    'register',
    'login',
    'checkout',
    'update_order_status',
    'update_cart',
    'logout',
    'add_to_cart'
];

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    in_array($page, $pagesAvecProtection, true)
) {
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !isset($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit("Erreur de sécurité : formulaire invalide.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($page === 'register') {
        $authController->register();

    } elseif ($page === 'login') {
        $authController->login();

    } elseif ($page === 'logout') {
        $authController->logout();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($page === 'add_to_cart') {
        $cartController->add();

    } elseif ($page === 'update_cart') {
        $cartController->update();
    }
}

if (
    $page === 'checkout' &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $orderController->checkout();
}

if (
    $page === 'update_order_status' &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $orderController->updateStatus();
}

if (
    in_array(
        $page,
        ['orders', 'order_details'],
        true
    ) &&
    !isset($_SESSION['user_id'])
) {
    header('Location: index.php?page=login');
    exit;
}

if (
    $page === 'admin_orders' &&
    (
        !isset($_SESSION['user_role']) ||
        $_SESSION['user_role'] !== 'admin'
    )
) {
    http_response_code(403);
    exit("Accès interdit.");
}

require_once __DIR__ . '/app/views/partials/header.php';

switch ($page) {

    case 'home':
        require_once __DIR__ . '/app/views/home.php';
        break;

    case 'register':
        require_once __DIR__ . '/app/views/register.php';
        break;

    case 'login':
        require_once __DIR__ . '/app/views/login.php';
        break;

    case 'cart':
        require_once __DIR__ . '/app/views/cart.php';
        break;

    case 'order_success':
        if (!isset($_SESSION['last_order_id'])) {
            header('Location: index.php');
            exit;
        }

        require_once __DIR__ . '/app/views/order_success.php';
        break;

    case 'orders':
        require_once __DIR__ . '/app/views/orders.php';
        break;

    case 'order_details':
        require_once __DIR__ . '/app/views/order_details.php';
        break;

    case 'admin_orders':
        require_once __DIR__ . '/app/views/admin_orders.php';
        break;

    default:
        http_response_code(404);
        echo "<h1>Page introuvable</h1>";
        break;
}

require_once __DIR__ . '/app/views/partials/footer.php';
