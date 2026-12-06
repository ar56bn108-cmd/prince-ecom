
<?php

class CartController
{
    private Product $productModel;

    public function __construct(Product $productModel)
    {
        $this->productModel = $productModel;
    }

    /**
     * Ajouter un produit au panier
     */
    public function add(): void
    {
        $productId = (int) ($_POST['id'] ?? 0);

        if ($productId <= 0) {
            header('Location: index.php');
            exit;
        }

        $product = $this->productModel->getById($productId);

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

    /**
     * Modifier la quantité ou supprimer un produit
     */
    public function update(): void
    {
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
}
