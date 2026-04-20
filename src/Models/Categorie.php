<?php
/**
 * Modèle Categorie
 */

class Categorie extends BaseModel {
    protected $table = 'categorie';
    protected $id_column = 'id_categorie';

    /**
     * Obtient une catégorie par nom
     */
    public function getByNom($nom) {
        return $this->findBy('nom', $nom);
    }

    /**
     * Obtient les catégories avec le nombre de critiques
     */
    public function getAllWithCount() {
        $query = "SELECT c.*, COUNT(cc.id_critique) as count
                  FROM categorie c
                  LEFT JOIN critique_categorie cc ON c.id_categorie = cc.id_categorie
                  GROUP BY c.id_categorie
                  ORDER BY c.nom";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Récupère les critiques d'une catégorie
     */
    public function getCritiques($categoryId, $limit = ITEMS_PER_PAGE, $offset = 0) {
        $query = "SELECT c.*, u.pseudo, COUNT(l.id_user) as likes_count
                  FROM critique c
                  JOIN user u ON c.id_user = u.id
                  LEFT JOIN liked l ON c.id = l.id_critique
                  JOIN critique_categorie cc ON c.id = cc.id_critique
                  WHERE cc.id_categorie = :category_id AND c.is_moderated = 1
                  GROUP BY c.id
                  ORDER BY c.is_pinned DESC, c.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
