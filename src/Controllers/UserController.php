<?php
/**
 * UserController - Tableau de bord utilisateur
 */

class UserController {
    /**
     * Tableau de bord du critique
     */
    public function dashboard() {
        AuthService::requireRole(ROLE_CRITIC);

        $userId = AuthService::getUserId();
        $userModel = new User();
        $user = $userModel->getById($userId);

        $page = $_GET['page'] ?? 1;
        $critiqueModel = new Critique();
        $total = count($critiqueModel->getByUser($userId));
        $pagination = Helper::paginate($page, $total);

        $critiques = $critiqueModel->getByUser($userId, ITEMS_PER_PAGE, $pagination['offset']);

        include BASE_PATH . '/views/user/dashboard.php';
    }
}
