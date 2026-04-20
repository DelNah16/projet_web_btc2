<?php
/**
 * Modèle User
 */

class User extends BaseModel {
    protected $table = 'user';

    /**
     * Obtient un utilisateur par email
     */
    public function getByEmail($email) {
        return $this->findBy('email', $email);
    }

    /**
     * Obtient un utilisateur par pseudo
     */
    public function getByPseudo($pseudo) {
        return $this->findBy('pseudo', $pseudo);
    }

    /**
     * Crée un nouvel utilisateur
     */
    public function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['role'] = ROLE_USER; // Rôle par défaut
        return $this->insert($data);
    }

    /**
     * Vérifie le mot de passe
     */
    public function verifyPassword($inputPassword, $hashedPassword) {
        return password_verify($inputPassword, $hashedPassword);
    }

    /**
     * Récupère les critiques d'un utilisateur
     */
    public function getCritiques($userId, $limit = null, $offset = 0) {
        $query = "SELECT c.*, u.pseudo, COUNT(l.id_user) as likes_count
                  FROM critique c
                  JOIN user u ON c.id_user = u.id
                  LEFT JOIN liked l ON c.id = l.id_critique
                  WHERE c.id_user = :user_id AND c.is_moderated = 1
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
     * Obtient les utilisateurs avec option de pagination
     */
    public function getAllUsers($limit = null, $offset = 0) {
        $query = "SELECT * FROM user WHERE is_active = 1 ORDER BY created_at DESC";
        if ($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
        }
        $stmt = $this->db->prepare($query);
        if ($limit) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Change le rôle d'un utilisateur
     */
    public function changeRole($userId, $newRole) {
        return $this->update($userId, ['role' => $newRole]);
    }

    /**
     * Désactive un utilisateur
     */
    public function deactivate($userId) {
        return $this->update($userId, ['is_active' => 0]);
    }

    /**
     * Active un utilisateur
     */
    public function activate($userId) {
        return $this->update($userId, ['is_active' => 1]);
    }
}
