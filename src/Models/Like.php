<?php
/**
 * Modèle Like
 */

class Like extends BaseModel {
    protected $table = 'liked';
    protected $id_column = 'id_user'; // Pas d'ID simple car clé composite

    /**
     * Ajoute un like
     */
    public function add($userId, $critiqueId) {
        $query = "INSERT INTO liked (id_user, id_critique) VALUES (:user_id, :critique_id)
                  ON DUPLICATE KEY UPDATE created_at = CURRENT_TIMESTAMP";
        $stmt = $this->db->prepare($query);
        return $stmt->execute(['user_id' => $userId, 'critique_id' => $critiqueId]);
    }

    /**
     * Supprime un like
     */
    public function remove($userId, $critiqueId) {
        $query = "DELETE FROM liked WHERE id_user = :user_id AND id_critique = :critique_id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute(['user_id' => $userId, 'critique_id' => $critiqueId]);
    }

    /**
     * Vérifie si un utilisateur a liké une critique
     */
    public function isLiked($userId, $critiqueId) {
        $query = "SELECT * FROM liked WHERE id_user = :user_id AND id_critique = :critique_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['user_id' => $userId, 'critique_id' => $critiqueId]);
        return $stmt->fetch() !== false;
    }

    /**
     * Obtient le nombre de likes d'une critique
     */
    public function getCountByCritique($critiqueId) {
        $query = "SELECT COUNT(*) as total FROM liked WHERE id_critique = :critique_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['critique_id' => $critiqueId]);
        $result = $stmt->fetch();
        return $result['total'];
    }

    /**
     * Obtient tous les likes d'une critique
     */
    public function getAllByCritique($critiqueId) {
        $query = "SELECT * FROM liked WHERE id_critique = :critique_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['critique_id' => $critiqueId]);
        return $stmt->fetchAll();
    }

    /**
     * Basculer un like (toggle)
     */
    public function toggle($userId, $critiqueId) {
        if ($this->isLiked($userId, $critiqueId)) {
            $this->remove($userId, $critiqueId);
            return 'removed';
        } else {
            $this->add($userId, $critiqueId);
            return 'added';
        }
    }
}
