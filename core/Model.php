<?php
/**
 * Base Model Class
 * 
 * All models extend this base class to inherit common database functionality.
 */

abstract class Model {
    protected $db;
    protected $table;
    protected $primaryKey = "id";
    protected $fillable = [];

    public function __construct() {
        $this->db = getDBConnection();
    }

    /**
     * Find all records
     */
    public function all($orderBy = null, $limit = null) {
        $sql = "SELECT * FROM {$this->table}";
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Find record by ID
     */
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Find record by field
     */
    public function findBy($field, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$value]);
        return $stmt->fetch();
    }

    /**
     * Find all records by field
     */
    public function findAllBy($field, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }

    /**
     * Create new record
     */
    public function create($data) {
        $fillableData = array_intersect_key($data, array_flip($this->fillable));
        
        $fields = array_keys($fillableData);
        $placeholders = ":" . implode(", :", $fields);
        $fieldList = implode(", ", $fields);
        
        $sql = "INSERT INTO {$this->table} ({$fieldList}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        
        if ($stmt->execute($fillableData)) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update record
     */
    public function update($id, $data) {
        $fillableData = array_intersect_key($data, array_flip($this->fillable));
        
        $setParts = [];
        foreach (array_keys($fillableData) as $field) {
            $setParts[] = "{$field} = :{$field}";
        }
        $setClause = implode(", ", $setParts);
        
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE {$this->primaryKey} = :id";
        $fillableData["id"] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($fillableData);
    }

    /**
     * Delete record
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Count records
     */
    public function count($where = null, $params = []) {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    /**
     * Paginate results
     */
    public function paginate($page = 1, $perPage = 10, $orderBy = null) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM {$this->table}";
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        $sql .= " LIMIT {$perPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchAll();
        
        $total = $this->count();
        $totalPages = ceil($total / $perPage);
        
        return [
            "data" => $data,
            "current_page" => $page,
            "per_page" => $perPage,
            "total" => $total,
            "total_pages" => $totalPages
        ];
    }

    /**
     * Execute raw SQL query
     */
    public function raw($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
