<?php
namespace Core;
use PDO;
use PDOException;

class Model {
    protected $db;
    protected $table;

    public function __construct() {
        if (!$this->db) {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            try {
                $this->db = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }
    }

    /**
     * Método SELECT genérico para consultas a la base de datos
     * @param array $options - Opciones de consulta:
     *   - columns: string con columnas (default: '*')
     *   - where: array con condiciones ['columna' => 'valor']
     *   - orderBy: string con ORDER BY
     *   - limit: int con LIMIT
     * @return array - Resultados de la consulta
     */
    public function select($options = []) {
        $columns = $options['columns'] ?? '*';
        $sql = "SELECT {$columns} FROM {$this->table}";
        $params = [];

        // WHERE
        if (!empty($options['where'])) {
            $conditions = [];
            foreach ($options['where'] as $column => $value) {
                $conditions[] = "{$column} = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        // ORDER BY
        if (!empty($options['orderBy'])) {
            $sql .= " ORDER BY {$options['orderBy']}";
        }

        // LIMIT
        if (!empty($options['limit'])) {
            $sql .= " LIMIT {$options['limit']}";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * SELECT por ID
     */
    public function selectById($id, $primaryKey = 'id') {
        $sql = "SELECT * FROM {$this->table} WHERE {$primaryKey} = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * SELECT con WHERE personalizado
     */
    public function selectWhere($where, $params = []) {
        $sql = "SELECT * FROM {$this->table} WHERE {$where}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * INSERT genérico
     */
    public function insert($data) {
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($data), '?');
        
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $columns) . ") 
                VALUES (" . implode(', ', $placeholders) . ")";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(array_values($data));
    }

    /**
     * UPDATE genérico
     */
    public function updateWhere($set, $where, $params = []) {
        $sql = "UPDATE {$this->table} SET {$set} WHERE {$where}";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * DELETE genérico (soft delete)
     */
    public function softDelete($id, $primaryKey = 'id') {
        return $this->updateWhere('activo = 0', "{$primaryKey} = ?", [$id]);
    }
}

