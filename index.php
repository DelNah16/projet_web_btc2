<?php
/**
 * INDEX.PHP - Routeur principal
 */

require_once dirname(__FILE__) . '/config/Config.php';
require_once dirname(__FILE__) . '/config/Database.php';
require_once dirname(__FILE__) . '/src/Autoload.php';

session_start();

// Parse URL
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$segments = !empty($url) ? explode('/', $url) : [];

$controller = $segments[0] ?? 'home';
$action = $segments[1] ?? 'index';
$param = $segments[2] ?? null;

ob_start();

try {
    switch ($controller) {
        case '':
        case 'home':
            (new PageController())->home();
            break;

        case 'critiques':
            if ($action === 'detail' && $param) {
                (new CritiqueController())->detail((int)$param);
            } elseif ($action === 'create') {
                (new CritiqueController())->create();
            } elseif ($action === 'edit' && $param) {
                (new CritiqueController())->edit((int)$param);
            } elseif ($action === 'delete' && $param) {
                (new CritiqueController())->delete((int)$param);
            } elseif ($action === 'like') {
                (new CritiqueController())->like();
            } else {
                (new PageController())->critiques();
            }
            break;

        case 'auth':
            if ($action === 'register') {
                (new AuthController())->register();
            } elseif ($action === 'login') {
                (new AuthController())->login();
            } elseif ($action === 'logout') {
                (new AuthController())->logout();
            }
            break;

        case 'dashboard':
            AuthService::requireRole(ROLE_CRITIC);
            (new UserController())->dashboard();
            break;

        case 'admin':
            if ($action === 'users') {
                (new AdminController())->manageUsers();
            } elseif ($action === 'critiques') {
                (new AdminController())->manageCritiques();
            } elseif ($action === 'categories') {
                if ($param === 'create') {
                    (new AdminController())->createCategory();
                } elseif ($param === 'edit') {
                    $categoryId = $segments[3] ?? null;
                    if ($categoryId) {
                        (new AdminController())->editCategory((int)$categoryId);
                    }
                } else {
                    (new AdminController())->manageCategories();
                }
            } else {
                (new AdminController())->dashboard();
            }
            break;

        default:
            http_response_code(404);
            include BASE_PATH . '/views/404.php';
    }
} catch (Exception $e) {
    if (DEBUG) {
        echo '<div class="alert alert-danger">Erreur: ' . htmlspecialchars($e->getMessage()) . '</div>';
    } else {
        http_response_code(500);
        include BASE_PATH . '/views/404.php';
    }
}

$content = ob_get_clean();
include BASE_PATH . '/views/layout.php';
