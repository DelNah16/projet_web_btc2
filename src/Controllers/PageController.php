<?php
/**
 * PageController - Pages principales et listing
 */

class PageController {
    /**
     * Page d'accueil
     */
    public function home() {
        $page = $_GET['page'] ?? 1;
        $critiqueModel = new Critique();
        
        $total = $critiqueModel->countModerated();
        $pagination = Helper::paginate($page, $total);
        
        $critiques = $critiqueModel->getAllWithCategories(
            ITEMS_PER_PAGE,
            $pagination['offset']
        );

        $currentUser = AuthService::getCurrentUser();

        include BASE_PATH . '/views/home.php';
    }

    /**
     * Listing des critiques
     */
    public function critiques() {
        $this->home();
    }
}
