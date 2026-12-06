
<?php

class OrderController
{
    private Order $orderModel;

    public function __construct(Order $orderModel)
    {
        $this->orderModel = $orderModel;
    }

    public function checkout(): void
    {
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
            $orderId = $this->orderModel->createOrder(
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

    public function updateStatus(): void
    {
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
            !is_string($status) ||
            !in_array($status, $statutsAutorises, true)
        ) {
            $_SESSION['admin_error'] = "Données invalides.";

            header('Location: index.php?page=admin_orders');
            exit;
        }

        try {
            $this->orderModel->updateStatus($orderId, $status);

            $_SESSION['admin_success'] =
                "Statut de la commande mis à jour.";

        } catch (Throwable $e) {
            error_log($e->getMessage());

            $_SESSION['admin_error'] =
                "Impossible de modifier le statut de la commande.";
        }

        header('Location: index.php?page=admin_orders');
        exit;
    }
}
