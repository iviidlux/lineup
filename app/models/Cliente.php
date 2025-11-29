<?php
namespace App\Models;
use Core\Model;

class Cliente extends Model {
    
    protected $table = 'clientes';
    
    public function getAll() {
        $sql = "SELECT c.*, c.estado_cliente,
                       u.nombre, u.apellido, u.email, u.telefono, u.fecha_registro
                FROM clientes c
                INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
                ORDER BY c.id_cliente DESC";
        return $this->db->query($sql)->fetchAll();
    }
    
    public function getById($id) {
        $sql = "SELECT c.*, u.nombre, u.apellido, u.email, u.telefono, u.fecha_registro
                FROM clientes c
                INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
                WHERE c.id_cliente = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getByUsuarioId($id_usuario) {
        $sql = "SELECT c.*, u.nombre, u.apellido, u.email, u.telefono
                FROM clientes c
                INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
                WHERE c.id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_usuario]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $sql = "INSERT INTO clientes (id_usuario, preferencias, tipo_cabello, alergias, notas)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['id_usuario'],
            $data['preferencias'] ?? null,
            $data['tipo_cabello'] ?? null,
            $data['alergias'] ?? null,
            $data['notas'] ?? null
        ]);
    }
    
    public function update($id, $data) {
        $sql = "UPDATE clientes SET 
                preferencias = ?, tipo_cabello = ?, alergias = ?, notas = ?
                WHERE id_cliente = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['preferencias'] ?? null,
            $data['tipo_cabello'] ?? null,
            $data['alergias'] ?? null,
            $data['notas'] ?? null,
            $id
        ]);
    }
    
    public function delete($id) {
        // Desactivar el usuario asociado
        $sql = "UPDATE usuarios u
                INNER JOIN clientes c ON c.id_usuario = u.id_usuario
                SET u.activo = 0
                WHERE c.id_cliente = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    public function getCitas($id_cliente, $limit = null) {
        $sql = "SELECT cit.*, s.nombre as servicio_nombre, s.duracion_minutos,
                       b.nombre as barberia_nombre,
                       u.nombre as barbero_nombre, u.apellido as barbero_apellido
                FROM citas cit
                INNER JOIN servicios s ON cit.id_servicio = s.id_servicio
                INNER JOIN barberias b ON cit.id_barberia = b.id_barberia
                INNER JOIN barberos bar ON cit.id_barbero = bar.id_barbero
                INNER JOIN usuarios u ON bar.id_usuario = u.id_usuario
                WHERE cit.id_cliente = ?
                ORDER BY cit.fecha_cita DESC, cit.hora_inicio DESC";
        
        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_cliente]);
        return $stmt->fetchAll();
    }
    
    public function incrementarVisitas($id_cliente) {
        $sql = "UPDATE clientes SET 
                total_visitas = total_visitas + 1,
                fecha_ultima_visita = CURDATE(),
                cliente_frecuente = IF(total_visitas + 1 >= 5, 1, 0)
                WHERE id_cliente = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_cliente]);
    }
}
