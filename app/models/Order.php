
<?php

class Order
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function createOrder(int $userId, array $cart): int
    {
        if ($userId <= 0) {
            throw new InvalidArgumentException("Utilisateur invalide.");
        }

        if (empty($cart)) {
            throw new RuntimeException("Le panier est vide.");
        }

        $this->pdo->beginTransaction();

        try {

            $totalCentimes = 0;
            $products = [];

            $sqlProduct = "
                SELECT id, prix
                FROM produits
                WHERE id = :id
            ";

            $stmtProduct = $this->pdo->prepare($sqlProduct);

            foreach ($cart as $productId => $quantity) {

                $productId = (int) $productId;
                $quantity = (int) $quantity;

                if (
                    $productId <= 0 ||
                    $quantity <= 0 ||
                    $quantity > 99
                ) {
                    throw new RuntimeException(
                        "Produit ou quantité invalide."
                    );
                }

                $stmtProduct->execute([
                    ':id' => $productId
                ]);

                $product = $stmtProduct->fetch();

                if (!$product) {
                    throw new RuntimeException(
                        "Un produit du panier est introuvable."
                    );
                }

                $prixUnitaire = (float) $product['prix'];

                if (
                    !is_finite($prixUnitaire) ||
                    $prixUnitaire <= 0
                ) {
                    throw new RuntimeException(
                        "Prix du produit invalide."
                    );
                }

                $prixCentimes = (int) round($prixUnitaire * 100);

                $totalCentimes += $prixCentimes * $quantity;

                $products[] = [
                    'id' => $productId,
                    'quantite' => $quantity,
                    'prix' => $prixUnitaire
                ];
            }

            if (empty($products) || $totalCentimes <= 0) {
                throw new RuntimeException(
                    "Impossible de créer une commande vide."
                );
            }

            $total = number_format(
                $totalCentimes / 100,
                2,
                '.',
                ''
            );

            $sqlOrder = "
                INSERT INTO commandes (utilisateur_id, total)
                VALUES (:utilisateur_id, :total)
            ";

            $stmtOrder = $this->pdo->prepare($sqlOrder);

            $stmtOrder->execute([
                ':utilisateur_id' => $userId,
                ':total' => $total
            ]);

            $orderId = (int) $this->pdo->lastInsertId();

            $sqlDetail = "
                INSERT INTO details_commandes
                (commande_id, produit_id, quantite, prix_unitaire)
                VALUES (:commande_id, :produit_id, :quantite, :prix_unitaire)
            ";

            $stmtDetail = $this->pdo->prepare($sqlDetail);

            foreach ($products as $product) {

                $stmtDetail->execute([
                    ':commande_id' => $orderId,
                    ':produit_id' => $product['id'],
                    ':quantite' => $product['quantite'],
                    ':prix_unitaire' => $product['prix']
                ]);
            }

            $this->pdo->commit();

            return $orderId;

        } catch (Throwable $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    public function getUserOrders(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $sql = "
            SELECT *
            FROM commandes
            WHERE utilisateur_id = :user_id
            ORDER BY date_commande DESC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll();
    }

    public function getOrderDetails(
        int $orderId,
        int $userId
    ): array {

        if ($orderId <= 0 || $userId <= 0) {
            return [];
        }

        $sql = "
            SELECT
                details_commandes.*,
                produits.nom AS produit_nom
            FROM details_commandes

            INNER JOIN produits
                ON details_commandes.produit_id = produits.id

            INNER JOIN commandes
                ON details_commandes.commande_id = commandes.id

            WHERE commandes.id = :order_id
            AND commandes.utilisateur_id = :user_id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':order_id' => $orderId,
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll();
    }

    public function updateStatus(int $orderId, string $status): bool
    {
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
            throw new InvalidArgumentException(
                "Identifiant ou statut invalide."
            );
        }

        $sql = "
            UPDATE commandes
            SET statut = :statut
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':statut' => $status,
            ':id' => $orderId
        ]);
    }
}
