<?php
/**
 * AuthController - Authentification
 */

class AuthController {
    /**
     * Affiche le formulaire d'inscription
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $pseudo = trim($_POST['pseudo'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $passwordConfirm = $_POST['password_confirm'] ?? '';

                AuthService::register($pseudo, $email, $password, $passwordConfirm);

                Helper::setFlash('success', 'Inscription réussie ! Veuillez vous connecter.');
                header('Location: ' . SITE_URL . 'auth/login');
                exit;
            } catch (Exception $e) {
                Helper::setFlash('error', $e->getMessage());
            }
        }

        include BASE_PATH . '/views/user/register.php';
    }

    /**
     * Affiche le formulaire de connexion
     */
    public function login() {
        if (AuthService::isLogged()) {
            header('Location: ' . SITE_URL);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';

                AuthService::login($email, $password);

                Helper::setFlash('success', 'Connexion réussie !');
                $redirect = $_GET['redirect'] ?? SITE_URL;
                header('Location: ' . $redirect);
                exit;
            } catch (Exception $e) {
                Helper::setFlash('error', $e->getMessage());
            }
        }

        include BASE_PATH . '/views/user/login.php';
    }

    /**
     * Déconnexion
     */
    public function logout() {
        AuthService::logout();
        Helper::setFlash('success', 'Vous avez été déconnecté.');
        header('Location: ' . SITE_URL);
        exit;
    }
}
