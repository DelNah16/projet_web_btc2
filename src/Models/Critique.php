<?php
/**
 * Modèle Critique
 */

class Critique extends BaseModel {
    protected $table = 'critique';

    /**
     * Récupère toutes les critiques modérées avec catégories
     */
    public function getAllWithCategories($limit = ITEMS_PER_PAGE, $offset = 0) {
        $query = "SELECT c.*, u.pseudo, u.id as user_id, COUNT(l.id_user) as likes_count,
                         GROUP_CONCAT(DISTINCT cat.id_categorie) as category_ids,
                         GROUP_CONCAT(DISTINCT cat.nom) as category_names
                  FROM critique c
                  JOIN user u ON c.id_user = u.id
                  LEFT JOIN liked l ON c.id = l.id_critique
                  LEFT JOIN critique_categorie cc ON c.id = cc.id_critique
                  LEFT JOIN categorie cat ON cc.id_categorie = cat.id_categorie
                  WHERE c.is_moderated = 1
                  GROUP BY c.id
                  ORDER BY c.is_pinned DESC, c.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Récupère une critique avec ses catégories
     */
    public function getWithCategories($critiqueId) {
        $query = "SELECT c.*, u.pseudo, u.id as user_id, COUNT(l.id_user) as likes_count,
                         GROUP_CONCAT(DISTINCT cat.id_categorie) as category_ids,
                         GROUP_CONCAT(DISTINCT cat.nom) as category_names
                  FROM critique c
                  JOIN user u ON c.id_user = u.id
                  LEFT JOIN liked l ON c.id = l.id_critique
                  LEFT JOIN critique_categorie cc ON c.id = cc.id_critique
                  LEFT JOIN categorie cat ON cc.id_categorie = cat.id_categorie
                  WHERE c.id = :id AND c.is_moderated = 1
                  GROUP BY c.id";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $critiqueId]);
        return $stmt->fetch();
    }

    /**
     * Ajoute une catégorie à une critique
     */
    public function addCategory($critiqueId, $categoryId) {
        $query = "INSERT IGNORE INTO critique_categorie (id_critique, id_categorie) VALUES (:critique_id, :category_id)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute(['critique_id' => $critiqueId, 'category_id' => $categoryId]);
    }

    /**
     * Supprime les catégories d'une critique
     */
    public function deleteCategories($critiqueId) {
        $query = "DELETE FROM critique_categorie WHERE id_critique = :critique_id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute(['critique_id' => $critiqueId]);
    }

    /**
     * Épingle une critique (admin)
     */
    public function pin($critiqueId) {
        return $this->update($critiqueId, ['is_pinned' => 1]);
    }

    /**
     * Désépingle une critique (admin)
     */
    public function unpin($critiqueId) {
        return $this->update($critiqueId, ['is_pinned' => 0]);
    }

    /**
     * Compte les critiques modérées
     */
    public function countModerated() {
        $query = "SELECT COUNT(*) as total FROM critique WHERE is_moderated = 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }

    /**
     * Récupère les critiques d'un utilisateur
     */
    public function getByUser($userId, $limit = null, $offset = 0) {
        $query = "SELECT c.*, u.pseudo, COUNT(l.id_user) as likes_count
                  FROM critique c
                  JOIN user u ON c.id_user = u.id
                  LEFT JOIN liked l ON c.id = l.id_critique
                  WHERE c.id_user = :user_id
                  GROUP BY c.id
                  ORDER BY c.created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        if ($limit) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Modère une critique
     */
    public function moderate($critiqueId, $approved = 1) {
        return $this->update($critiqueId, ['is_moderated' => $approved]);
    }
}
