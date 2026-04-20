<?php
/**
 * Classe BaseModel - Classe parente pour CRUD générique
 */

abstract class BaseModel {
    protected $table;
    protected $db;
    protected $id_column = 'id';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Récupère un enregistrement par ID
     */
    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE {$this->id_column} = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Récupère tous les enregistrements
     */
    public function getAll($limit = null, $offset = 0) {
        $query = "SELECT * FROM {$this->table}";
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
     * Compte les enregistrements
     */
    public function count() {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }

    /**
     * Insère un enregistrement
     */
    public function insert($data) {
        $columns = implode(',', array_keys($data));
        $placeholders = implode(',', array_map(fn($k) => ":$k", array_keys($data)));
        $query = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        
        $stmt = $this->db->prepare($query);
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->execute();
        return $this->db->lastInsertId();
    }

    /**
     * Met à jour un enregistrement
     */
    public function update($id, $data) {
        $set = implode(',', array_map(fn($k) => "$k = :$k", array_keys($data)));
        $query = "UPDATE {$this->table} SET $set WHERE {$this->id_column} = :id";
        
        $stmt = $this->db->prepare($query);
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    /**
     * Supprime un enregistrement
     */
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE {$this->id_column} = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Recherche personnalisée
     */
    public function findBy($column, $value) {
        $query = "SELECT * FROM {$this->table} WHERE $column = :value";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['value' => $value]);
        return $stmt->fetch();
    }

    /**
     * Recherche multi-colonnes
     */
    public function findByMultiple($conditions) {
        $where = implode(' AND ', array_map(fn($k) => "$k = :$k", array_keys($conditions)));
        $query = "SELECT * FROM {$this->table} WHERE $where";
        $stmt = $this->db->prepare($query);
        $stmt->execute($conditions);
        return $stmt->fetch();
    }
}
