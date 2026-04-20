<?php
/**
 * Service d'authentification
 */

class AuthService {
    /**
     * Enregistre un utilisateur
     */
    public static function register($pseudo, $email, $password, $passwordConfirm) {
        // Validations
        if (empty($pseudo) || empty($email) || empty($password)) {
            throw new Exception('Tous les champs sont requis');
        }

        if (strlen($pseudo) < 3 || strlen($pseudo) > 50) {
            throw new Exception('Le pseudo doit contenir entre 3 et 50 caractères');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Email invalide');
        }

        if (strlen($password) < 6) {
            throw new Exception('Le mot de passe doit contenir au moins 6 caractères');
        }

        if ($password !== $passwordConfirm) {
            throw new Exception('Les mots de passe ne correspondent pas');
        }

        $userModel = new User();

        // Vérifie si le pseudo existe déjà
        if ($userModel->getByPseudo($pseudo)) {
            throw new Exception('Le pseudo existe déjà');
        }

        // Vérifie si l'email existe déjà
        if ($userModel->getByEmail($email)) {
            throw new Exception('L\'email existe déjà');
        }

        // Crée l'utilisateur
        $userId = $userModel->create([
            'pseudo' => $pseudo,
            'email' => $email,
            'password' => $password
        ]);

        return $userId;
    }

    /**
     * Connecte un utilisateur
     */
    public static function login($email, $password) {
        if (empty($email) || empty($password)) {
            throw new Exception('Email et mot de passe requis');
        }

        $userModel = new User();
        $user = $userModel->getByEmail($email);

        if (!$user) {
            throw new Exception('Email ou mot de passe incorrect');
        }

        if (!$user['is_active']) {
            throw new Exception('Ce compte a été désactivé');
        }

        if (!$userModel->verifyPassword($password, $user['password'])) {
            throw new Exception('Email ou mot de passe incorrect');
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['pseudo'] = $user['pseudo'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];

        return $user;
    }

    /**
     * Déconnecte l'utilisateur
     */
    public static function logout() {
        session_destroy();
    }

    /**
     * Récupère l'utilisateur connecté
     */
    public static function getCurrentUser() {
        if (!self::isLogged()) {
            return null;
        }

        $userModel = new User();
        return $userModel->getById($_SESSION['user_id']);
    }

    /**
     * Vérifie si l'utilisateur est connecté
     */
    public static function isLogged() {
        return !empty($_SESSION['user_id']);
    }

    /**
     * Obtient l'ID de l'utilisateur connecté
     */
    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Obtient le pseudo de l'utilisateur connecté
     */
    public static function getPseudo() {
        return $_SESSION['pseudo'] ?? 'Anonyme';
    }

    /**
     * Obtient le rôle de l'utilisateur connecté
     */
    public static function getRole() {
        return $_SESSION['role'] ?? ROLE_USER;
    }

    /**
     * Vérifie si l'utilisateur a un rôle spécifique (avec hiérarchie)
     * Hiérarchie: admin > critic > user
     */
    public static function hasRole($role) {
        if (!self::isLogged()) {
            return false;
        }

        $currentRole = self::getRole();
        $roleHierarchy = [
            'user' => 1,
            'critic' => 2,
            'admin' => 3
        ];

        if (is_array($role)) {
            return in_array($currentRole, $role);
        }

        // Vérification avec hiérarchie : le rôle doit être celui demandé ou supérieur
        return ($roleHierarchy[$currentRole] ?? 0) >= ($roleHierarchy[$role] ?? 0);
    }

    /**
     * Vérifie si l'utilisateur est admin UNIQUEMENT
     */
    public static function isAdmin() {
        return self::getRole() === ROLE_ADMIN;
    }

    /**
     * Vérifie si l'utilisateur est critique OU admin
     */
    public static function isCriticOrHigher() {
        $roleHierarchy = [
            'user' => 1,
            'critic' => 2,
            'admin' => 3
        ];
        return ($roleHierarchy[self::getRole()] ?? 0) >= 2;
    }

    /**
     * Force la connexion
     */
    public static function requireLogin() {
        if (!self::isLogged()) {
            header('Location: ' . SITE_URL . 'auth/login?redirect=' . urlencode($_SERVER['REQUEST_URI']));
            exit;
        }
    }

    /**
     * Force un rôle spécifique
     */
    public static function requireRole($role) {
        self::requireLogin();

        if (!self::hasRole($role)) {
            http_response_code(403);
            die('<h1>❌ Accès refusé</h1><p>Vous n\'avez pas les droits pour accéder à cette page.</p>');
        }
    }
}
