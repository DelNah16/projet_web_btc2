<?php
/**
 * CritiqueController - Gestion des critiques
 */

class CritiqueController {
    /**
     * Page détail d'une critique
     */
    public function detail($critiqueId) {
        $critiqueModel = new Critique();
        $critique = $critiqueModel->getWithCategories($critiqueId);

        if (!$critique) {
            http_response_code(404);
            die('<h1>❌ Critique non trouvée</h1>');
        }

        $currentUser = AuthService::getCurrentUser();
        $isLiked = false;

        if ($currentUser) {
            $likeModel = new Like();
            $isLiked = $likeModel->isLiked($currentUser['id'], $critiqueId);
        }

        include BASE_PATH . '/views/critiques/detail.php';
    }

    /**
     * Formulaire de création
     */
    public function create() {
        AuthService::requireRole(ROLE_CRITIC);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $titre = trim($_POST['titre'] ?? '');
                $contenu = trim($_POST['contenu'] ?? '');
                $note = (int)($_POST['note'] ?? 0);
                $categories = $_POST['categories'] ?? [];

                if (empty($titre) || empty($contenu)) {
                    throw new Exception('Titre et contenu requis');
                }

                if ($note < RATING_MIN || $note > RATING_MAX) {
                    throw new Exception('Note invalide');
                }

                $critiqueModel = new Critique();
                $critiqueId = $critiqueModel->insert([
                    'titre' => $titre,
                    'contenu' => $contenu,
                    'note' => $note,
                    'id_user' => AuthService::getUserId(),
                    'is_moderated' => 1
                ]);

                // Ajouter les catégories
                foreach ($categories as $categoryId) {
                    $critiqueModel->addCategory($critiqueId, (int)$categoryId);
                }

                Helper::setFlash('success', 'Critique créée avec succès !');
                header('Location: ' . SITE_URL . 'critiques/detail/' . $critiqueId);
                exit;
            } catch (Exception $e) {
                Helper::setFlash('error', $e->getMessage());
            }
        }

        $categorieModel = new Categorie();
        $categories = $categorieModel->getAll();

        include BASE_PATH . '/views/critiques/create.php';
    }

    /**
     * Modification d'une critique
     */
    public function edit($critiqueId) {
        AuthService::requireRole(ROLE_CRITIC);

        $critiqueModel = new Critique();
        $critique = $critiqueModel->getWithCategories($critiqueId);

        if (!$critique) {
            http_response_code(404);
            die('<h1>❌ Critique non trouvée</h1>');
        }

        if ($critique['user_id'] != AuthService::getUserId() && !AuthService::isAdmin()) {
            http_response_code(403);
            die('<h1>❌ Accès refusé</h1>');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $titre = trim($_POST['titre'] ?? '');
                $contenu = trim($_POST['contenu'] ?? '');
                $note = (int)($_POST['note'] ?? 0);
                $categories = $_POST['categories'] ?? [];

                if (empty($titre) || empty($contenu)) {
                    throw new Exception('Titre et contenu requis');
                }

                $critiqueModel->update($critiqueId, [
                    'titre' => $titre,
                    'contenu' => $contenu,
                    'note' => $note,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

                // Mettre à jour les catégories
                $critiqueModel->deleteCategories($critiqueId);
                foreach ($categories as $categoryId) {
                    $critiqueModel->addCategory($critiqueId, (int)$categoryId);
                }

                Helper::setFlash('success', 'Critique modifiée avec succès !');
                header('Location: ' . SITE_URL . 'critiques/detail/' . $critiqueId);
                exit;
            } catch (Exception $e) {
                Helper::setFlash('error', $e->getMessage());
            }
        }

        $categorieModel = new Categorie();
        $categories = $categorieModel->getAll();
        $selectedCategories = $critique['category_ids'] ? explode(',', $critique['category_ids']) : [];

        include BASE_PATH . '/views/critiques/edit.php';
    }

    /**
     * Suppression d'une critique
     */
    public function delete($critiqueId) {
        AuthService::requireRole(ROLE_CRITIC);

        $critiqueModel = new Critique();
        $critique = $critiqueModel->getById($critiqueId);

        if (!$critique) {
            http_response_code(404);
            die('<h1>❌ Critique non trouvée</h1>');
        }

        if ($critique['id_user'] != AuthService::getUserId() && !AuthService::isAdmin()) {
            http_response_code(403);
            die('<h1>❌ Accès refusé</h1>');
        }

        $critiqueModel->delete($critiqueId);
        Helper::setFlash('success', 'Critique supprimée avec succès');
        header('Location: ' . SITE_URL);
        exit;
    }

    /**
     * AJAX Like
     */
    public function like() {
        header('Content-Type: application/json');
        AuthService::requireLogin();

        try {
            $critiqueId = (int)($_POST['critique_id'] ?? 0);
            if (!$critiqueId) {
                throw new Exception('ID critique invalide');
            }

            $critiqueModel = new Critique();
            $critique = $critiqueModel->getById($critiqueId);

            if (!$critique) {
                throw new Exception('Critique non trouvée');
            }

            $likeModel = new Like();
            $action = $likeModel->toggle(AuthService::getUserId(), $critiqueId);

            $count = $likeModel->getCountByCritique($critiqueId);

            echo json_encode([
                'success' => true,
                'action' => $action,
                'count' => $count
            ]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
        exit;
    }
}
