
<?php

class AuthController
{
    private User $userModel;

    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
    }

    public function register(): void
    {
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
        } elseif ($this->userModel->emailExists($email)) {
            $erreur = "Cette adresse email est déjà utilisée.";
        }

        if ($erreur === null) {
            try {
                $this->userModel->register(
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

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        $user = $this->userModel->login($email);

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

    public function logout(): void
    {
        $_SESSION = [];

        session_destroy();

        header('Location: index.php');
        exit;
    }
}
