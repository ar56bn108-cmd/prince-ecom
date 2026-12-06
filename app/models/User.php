
<?php

class User
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function register(
        string $nom,
        string $prenom,
        string $email,
        string $motDePasse
    ): bool {

        $email = strtolower(trim($email));

        if (strlen($motDePasse) < 8) {
            throw new InvalidArgumentException(
                "Le mot de passe doit contenir au moins 8 caractères."
            );
        }

        $sql = "INSERT INTO utilisateurs
                (nom, prenom, email, mot_de_passe, role)
                VALUES (:nom, :prenom, :email, :mot_de_passe, 'client')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT)
        ]);
    }

    public function emailExists(string $email): bool
    {
        $email = strtolower(trim($email));

        $sql = "SELECT id FROM utilisateurs WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch() !== false;
    }

    public function login(string $email): array|false
    {
        $email = strtolower(trim($email));

        $sql = "SELECT * FROM utilisateurs WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch();
    }
}
