<?php
/**
 * AdminController - Panneau d'administration
 */

class AdminController {
    /**
     * Tableau de bord admin
     */
    public function dashboard() {
        AuthService::requireRole(ROLE_ADMIN);

        $userModel = new User();
        $critiqueModel = new Critique();
        $categorieModel = new Categorie();

        $stats = [
            'users' => $userModel->count(),
            'critiques' => $critiqueModel->count(),
            'categories' => $categorieModel->count(),
        ];

        include BASE_PATH . '/views/admin/dashboard.php';
    }

    /**
     * Gestion des utilisateurs
     */
    public function manageUsers() {
        AuthService::requireRole(ROLE_ADMIN);

        $userModel = new User();
        $page = $_GET['page'] ?? 1;
        $total = $userModel->count();
        $pagination = Helper::paginate($page, $total);

        $users = $userModel->getAllUsers(ITEMS_PER_PAGE, $pagination['offset']);

        // Traitement des actions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $userId = (int)($_POST['user_id'] ?? 0);

            if ($userId == AuthService::getUserId()) {
                Helper::setFlash('error', 'Vous ne pouvez pas modifier votre propre compte');
            } else {
                switch ($action) {
                    case 'change_role':
                        $newRole = $_POST['role'] ?? ROLE_USER;
                        $userModel->changeRole($userId, $newRole);
                        Helper::setFlash('success', 'Rôle modifié');
                        break;

                    case 'deactivate':
                        $userModel->deactivate($userId);
                        Helper::setFlash('success', 'Utilisateur désactivé');
                        break;

                    case 'activate':
                        $userModel->activate($userId);
                        Helper::setFlash('success', 'Utilisateur activé');
                        break;
                }
                header('Location: ' . SITE_URL . 'admin/users');
                exit;
            }
        }

        include BASE_PATH . '/views/admin/users.php';
    }

    /**
     * Gestion des critiques
     */
    public function manageCritiques() {
        AuthService::requireRole(ROLE_ADMIN);

        $critiqueModel = new Critique();
        $page = $_GET['page'] ?? 1;
        $total = $critiqueModel->count();
        $pagination = Helper::paginate($page, $total);

        $critiques = $critiqueModel->getAllWithCategories(ITEMS_PER_PAGE, $pagination['offset']);

        // Traitement des actions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $critiqueId = (int)($_POST['critique_id'] ?? 0);

            switch ($action) {
                case 'pin':
                    $critiqueModel->pin($critiqueId);
                    Helper::setFlash('success', 'Critique épinglée');
                    break;

                case 'unpin':
                    $critiqueModel->unpin($critiqueId);
                    Helper::setFlash('success', 'Critique désépinglée');
                    break;

                case 'delete':
                    $critiqueModel->delete($critiqueId);
                    Helper::setFlash('success', 'Critique supprimée');
                    break;
            }
            header('Location: ' . SITE_URL . 'admin/critiques');
            exit;
        }

        include BASE_PATH . '/views/admin/critiques.php';
    }

    /**
     * Gestion des catégories
     */
    public function manageCategories() {
        AuthService::requireRole(ROLE_ADMIN);

        $categorieModel = new Categorie();
        $categories = $categorieModel->getAllWithCount();

        // Traitement des actions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $categoryId = (int)($_POST['category_id'] ?? 0);

            switch ($action) {
                case 'delete':
                    $categorieModel->delete($categoryId);
                    Helper::setFlash('success', 'Catégorie supprimée');
                    break;
            }
            header('Location: ' . SITE_URL . 'admin/categories');
            exit;
        }

        include BASE_PATH . '/views/admin/categories.php';
    }

    /**
     * Créer une catégorie
     */
    public function createCategory() {
        AuthService::requireRole(ROLE_ADMIN);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $nom = trim($_POST['nom'] ?? '');

                if (empty($nom)) {
                    throw new Exception('Le nom de la catégorie est requis');
                }

                if (strlen($nom) > 100) {
                    throw new Exception('Le nom ne doit pas dépasser 100 caractères');
                }

                $categorieModel = new Categorie();
                
                // Vérifier si la catégorie existe déjà
                if ($categorieModel->getByNom($nom)) {
                    throw new Exception('Cette catégorie existe déjà');
                }

                $categorieModel->insert(['nom' => $nom]);
                Helper::setFlash('success', 'Catégorie créée avec succès');
                header('Location: ' . SITE_URL . 'admin/categories');
                exit;
            } catch (Exception $e) {
                Helper::setFlash('error', $e->getMessage());
            }
        }

        include BASE_PATH . '/views/admin/category_form.php';
    }

    /**
     * Modifier une catégorie
     */
    public function editCategory($categoryId) {
        AuthService::requireRole(ROLE_ADMIN);

        $categorieModel = new Categorie();
        $category = $categorieModel->getById($categoryId);

        if (!$category) {
            http_response_code(404);
            die('<h1>❌ Catégorie non trouvée</h1>');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $nom = trim($_POST['nom'] ?? '');

                if (empty($nom)) {
                    throw new Exception('Le nom de la catégorie est requis');
                }

                if (strlen($nom) > 100) {
                    throw new Exception('Le nom ne doit pas dépasser 100 caractères');
                }

                // Vérifier l'unicité du nom (sauf pour cette catégorie)
                $existing = $categorieModel->getByNom($nom);
                if ($existing && $existing['id_categorie'] != $categoryId) {
                    throw new Exception('Cette catégorie existe déjà');
                }

                $categorieModel->update($categoryId, ['nom' => $nom]);
                Helper::setFlash('success', 'Catégorie modifiée avec succès');
                header('Location: ' . SITE_URL . 'admin/categories');
                exit;
            } catch (Exception $e) {
                Helper::setFlash('error', $e->getMessage());
            }
        }

        include BASE_PATH . '/views/admin/category_form.php';
    }
}
