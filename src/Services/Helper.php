<?php
/**
 * Utilitaires globaux
 */

class Helper {
    /**
     * Affiche du texte/HTML sécurisé
     */
    public static function esc($text) {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Formate une date
     */
    public static function formatDate($date) {
        $time = strtotime($date);
        return date('d/m/Y H:i', $time);
    }

    /**
     * Formate la date relative
     */
    public static function timeAgo($date) {
        $time = strtotime($date);
        $diff = time() - $time;

        if ($diff < 60) {
            return 'À l\'instant';
        } elseif ($diff < 3600) {
            return 'Il y a ' . floor($diff / 60) . 'min';
        } elseif ($diff < 86400) {
            return 'Il y a ' . floor($diff / 3600) . 'h';
        } elseif ($diff < 604800) {
            return 'Il y a ' . floor($diff / 86400) . 'j';
        } else {
            return date('d/m/Y', $time);
        }
    }

    /**
     * Génère une étoile de rating
     */
    public static function renderStars($rating) {
        $rating = min(10, max(0, (int)$rating));
        $full = $rating / 2; // Convertir /10 en /5
        $html = '';
        
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= floor($full)) {
                $html .= '⭐';
            } elseif ($i - 0.5 <= $full) {
                $html .= '⭐';
            } else {
                $html .= '☆';
            }
        }
        
        return $html . ' (' . $rating . '/10)';
    }

    /**
     * Affiche un message flash
     */
    public static function getFlash($key) {
        $message = $_SESSION['flash'][$key] ?? null;
        if ($message) {
            unset($_SESSION['flash'][$key]);
        }
        return $message;
    }

    /**
     * Définit un message flash
     */
    public static function setFlash($key, $message) {
        $_SESSION['flash'][$key] = $message;
    }

    /**
     * Affiche les alertes Bootstrap
     */
    public static function showAlerts() {
        $html = '';
        
        if ($success = self::getFlash('success')) {
            $html .= '<div class="alert alert-success alert-dismissible fade show" role="alert">';
            $html .= '✓ ' . self::esc($success);
            $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            $html .= '</div>';
        }

        if ($error = self::getFlash('error')) {
            $html .= '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
            $html .= '✕ ' . self::esc($error);
            $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            $html .= '</div>';
        }

        if ($info = self::getFlash('info')) {
            $html .= '<div class="alert alert-info alert-dismissible fade show" role="alert">';
            $html .= 'ℹ ' . self::esc($info);
            $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            $html .= '</div>';
        }

        echo $html;
    }

    /**
     * Obtient le rôle en texte
     */
    public static function getRoleText($roleId) {
        return ROLES[$roleId] ?? 'Inconnu';
    }

    /**
     * Vérifie l'ownership d'une critique (propriétaire OU admin)
     */
    public static function isOwner($critiqueUserId) {
        if (!AuthService::isLogged()) {
            return false;
        }
        return $critiqueUserId == AuthService::getUserId() || AuthService::isAdmin();
    }

    /**
     * Paginate les résultats
     */
    public static function paginate($page = 1, $total = 0, $itemsPerPage = ITEMS_PER_PAGE) {
        $totalPages = ceil($total / $itemsPerPage);
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $itemsPerPage;

        return [
            'page' => $page,
            'totalPages' => $totalPages,
            'offset' => $offset,
            'itemsPerPage' => $itemsPerPage,
            'total' => $total
        ];
    }
}
