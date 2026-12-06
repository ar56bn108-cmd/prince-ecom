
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

$productModel = new Product($pdo);
$userModel = new User($pdo);
$orderModel = new Order($pdo);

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

        exit(
            "Erreur CSRF<br>" .
            "Page : " . htmlspecialchars($page) . "<br>" .
            "Jeton reçu : " . htmlspecialchars((string) $token) . "<br>" .
            "Jeton session : " .
            htmlspecialchars($_SESSION['csrf_token'] ?? 'ABSENT')
        );
    }
}

if (
    $page === 'register' &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $erreur = null;

    if (
        $nom === '' ||
        $prenom === '' ||
        $email === '' ||
        $motDePasse === ''
    ) {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email est invalide.";
    } elseif (strlen($motDePasse) < 8) {
        $erreur = "Le mot de passe doit contenir au moins 8 caractères.";
    } elseif ($userModel->emailExists($email)) {
        $erreur = "Cette adresse email est déjà utilisée.";
    }

    if ($erreur === null) {
        try {
            $userModel->register(
                $nom,
                $prenom,
                $email,
                $motDePasse
            );

            header('Location: index.php?page=login&inscription=ok');
            exit;

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $erreur = "Une erreur est survenue pendant l'inscription.";
        }
    }

    $_SESSION['register_error'] = $erreur;

    header('Location: index.php?page=register');
    exit;
}

if (
    $page === 'login' &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $user = $userModel->login($email);

    if (
        $user &&
        password_verify($motDePasse, $user['mot_de_passe'])
    ) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_nom'] = $user['prenom'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['is_admin'] = ($user['role'] === 'admin');

        header('Location: index.php');
        exit;
    }

    $_SESSION['login_error'] = "Email ou mot de passe incorrect.";

    header('Location: index.php?page=login');
    exit;
}

if (
    $page === 'logout' &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $_SESSION = [];

    session_destroy();

    header('Location: index.php');
    exit;
}

if (
    $page === 'add_to_cart' &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $productId = (int) ($_POST['id'] ?? 0);

    if ($productId <= 0) {
        header('Location: index.php');
        exit;
    }

    $product = $productModel->getById($productId);

    if (!$product) {
        header('Location: index.php');
        exit;
    }

    if (!isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] = 0;
    }

    if ($_SESSION['cart'][$productId] < 99) {
        $_SESSION['cart'][$productId]++;
    }

    header('Location: index.php?page=cart');
    exit;
}

if (
    $page === 'update_cart' &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $productId = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if (isset($_SESSION['cart'][$productId])) {

        if ($action === 'increase') {

            if ($_SESSION['cart'][$productId] < 99) {
                $_SESSION['cart'][$productId]++;
            }

        } elseif ($action === 'decrease') {

            $_SESSION['cart'][$productId]--;

            if ($_SESSION['cart'][$productId] <= 0) {
                unset($_SESSION['cart'][$productId]);
            }

        } elseif ($action === 'remove') {

            unset($_SESSION['cart'][$productId]);
        }
    }

    header('Location: index.php?page=cart');
    exit;
}

if (
    $page === 'checkout' &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?page=login');
        exit;
    }

    if (empty($_SESSION['cart'])) {
        header('Location: index.php?page=cart');
        exit;
    }

    $checkoutToken = $_POST['checkout_token'] ?? '';

    if (
        !is_string($checkoutToken) ||
        empty($_SESSION['checkout_token']) ||
        !hash_equals($_SESSION['checkout_token'], $checkoutToken)
    ) {
        $_SESSION['checkout_error'] =
            "Cette commande a déjà été envoyée ou le formulaire est invalide.";

        header('Location: index.php?page=cart');
        exit;
    }

    unset($_SESSION['checkout_token']);

    try {

        $orderId = $orderModel->createOrder(
            (int) $_SESSION['user_id'],
            $_SESSION['cart']
        );

        $_SESSION['cart'] = [];

        $_SESSION['last_order_id'] = $orderId;

        $_SESSION['checkout_token'] = bin2hex(random_bytes(32));

        header('Location: index.php?page=order_success');
        exit;

    } catch (Throwable $e) {

        error_log($e->getMessage());

        $_SESSION['checkout_token'] = bin2hex(random_bytes(32));

        $_SESSION['checkout_error'] =
            "Une erreur est survenue lors de la commande.";

        header('Location: index.php?page=cart');
        exit;
    }
}

if (
    $page === 'update_order_status' &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    if (
        !isset($_SESSION['user_role']) ||
        $_SESSION['user_role'] !== 'admin'
    ) {
        http_response_code(403);
        exit("Accès interdit.");
    }

    $orderId = (int) ($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    $statutsAutorises = [
        'en_attente',
        'validee',
        'expediee',
        'livree'
    ];

    if (
        $orderId <= 0 ||
        !in_array($status, $statutsAutorises, true)
    ) {
        $_SESSION['admin_error'] = "Données invalides.";

        header('Location: index.php?page=admin_orders');
        exit;
    }

    try {
        $sql = "
            UPDATE commandes
            SET statut = :statut
            WHERE id = :id
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':statut' => $status,
            ':id' => $orderId
        ]);

        $_SESSION['admin_success'] = "Statut de la commande mis à jour.";

    } catch (Throwable $e) {
        error_log($e->getMessage());

        $_SESSION['admin_error'] =
            "Impossible de modifier le statut de la commande.";
    }

    header('Location: index.php?page=admin_orders');
    exit;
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
