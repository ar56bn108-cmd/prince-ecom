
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
}
