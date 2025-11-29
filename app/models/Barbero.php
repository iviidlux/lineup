<?php
namespace App\Models;
use Core\Model;

class Barbero extends Model {
    
    protected $table = 'barberos';
    
    public function getAll() {
        $sql = "SELECT b.*, b.estatus as estado_barbero,
                       u.nombre, u.apellido, u.email, u.telefono,
                       bar.nombre as barberia_nombre
                FROM barberos b
                INNER JOIN usuarios u ON b.id_usuario = u.id_usuario
                INNER JOIN barberias bar ON b.id_barberia = bar.id_barberia
                ORDER BY b.id_barbero DESC";
        return $this->db->query($sql)->fetchAll();
    }
    
    public function getById($id) {
        $sql = "SELECT b.*, u.nombre, u.apellido, u.email, u.telefono,
                       bar.nombre as barberia_nombre
                FROM barberos b
                INNER JOIN usuarios u ON b.id_usuario = u.id_usuario
                INNER JOIN barberias bar ON b.id_barberia = bar.id_barberia
                WHERE b.id_barbero = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getByUsuarioId($id_usuario) {
        $sql = "SELECT b.*, bar.nombre as barberia_nombre
                FROM barberos b
                INNER JOIN barberias bar ON b.id_barberia = bar.id_barberia
                WHERE b.id_usuario = ? AND b.estatus = 'activo'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_usuario]);
        return $stmt->fetch();
    }
    
    public function getByBarberia($id_barberia) {
        $sql = "SELECT b.*, u.nombre, u.apellido, u.email, u.telefono
                FROM barberos b
                INNER JOIN usuarios u ON b.id_usuario = u.id_usuario
                WHERE b.id_barberia = ? AND b.estatus = 'activo'
                ORDER BY u.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_barberia]);
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $sql = "INSERT INTO barberos (id_usuario, id_barberia, especialidades, 
                anos_experiencia, horario_inicio, horario_fin, fecha_contratacion, notas)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['id_usuario'],
            $data['id_barberia'],
            $data['especialidades'] ?? null,
            $data['anos_experiencia'] ?? 0,
            $data['horario_inicio'] ?? '09:00:00',
            $data['horario_fin'] ?? '18:00:00',
            $data['fecha_contratacion'] ?? date('Y-m-d'),
            $data['notas'] ?? null
        ]);
    }
    
    public function update($id, $data) {
        $sql = "UPDATE barberos SET 
                id_barberia = ?, especialidades = ?, anos_experiencia = ?,
                estatus = ?, horario_inicio = ?, horario_fin = ?, notas = ?
                WHERE id_barbero = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['id_barberia'],
            $data['especialidades'] ?? null,
            $data['anos_experiencia'] ?? 0,
            $data['estatus'] ?? 'activo',
            $data['horario_inicio'] ?? '09:00:00',
            $data['horario_fin'] ?? '18:00:00',
            $data['notas'] ?? null,
            $id
        ]);
    }
    
    public function delete($id) {
        return $this->updateWhere("estatus = 'inactivo'", 'id_barbero = ?', [$id]);
    }
    
    public function getCalificacionPromedio($id_barbero) {
        $sql = "SELECT AVG(calificacion) as promedio, COUNT(*) as total
                FROM calificaciones
                WHERE id_barbero = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_barbero]);
        return $stmt->fetch();
    }
}
