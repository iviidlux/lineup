<?php
namespace App\Models;
use Core\Model;

class Servicio extends Model {
    
    protected $table = 'servicios';
    
    public function getAll() {
        return $this->select([
            'where' => ['activo' => 1],
            'orderBy' => 'id_servicio DESC'
        ]);
    }
    
    public function getById($id) {
        return $this->selectById($id, 'id_servicio');
    }
    
    public function getByCategoria($categoria) {
        return $this->selectWhere('categoria = ? AND activo = 1 ORDER BY nombre', [$categoria]);
    }
    
    public function getByBarberia($id_barberia) {
        $sql = "SELECT s.id_servicio, 
                COALESCE(sb.nombre_personalizado, s.nombre) as nombre, 
                COALESCE(sb.descripcion_personalizada, s.descripcion) as descripcion, 
                COALESCE(sb.duracion_personalizada, s.duracion_minutos) as duracion, 
                s.categoria, s.activo,
                COALESCE(sb.precio_especifico, s.precio_base) as precio,
                sb.disponible, sb.id_servicio_barberia as id_barberia_servicio
                FROM servicios s
                INNER JOIN servicios_barberia sb ON s.id_servicio = sb.id_servicio
                WHERE sb.id_barberia = ? AND sb.disponible = 1 AND s.activo = 1
                ORDER BY s.categoria, s.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_barberia]);
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $sql = "INSERT INTO servicios (nombre, descripcion, duracion_minutos, precio_base, categoria)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'] ?? null,
            $data['duracion_minutos'] ?? 30,
            $data['precio_base'],
            $data['categoria'] ?? 'corte'
        ]);
    }
    
    public function update($id, $data) {
        $sql = "UPDATE servicios SET 
                nombre = ?, descripcion = ?, duracion_minutos = ?,
                precio_base = ?, categoria = ?, activo = ?
                WHERE id_servicio = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'] ?? null,
            $data['duracion_minutos'] ?? 30,
            $data['precio_base'],
            $data['categoria'] ?? 'corte',
            $data['activo'] ?? 1,
            $id
        ]);
    }
    
    public function delete($id) {
        return $this->softDelete($id, 'id_servicio');
    }
    
    public function asignarABarberia($id_servicio, $id_barberia, $precio_especifico = null) {
        $sql = "INSERT INTO servicios_barberia (id_servicio, id_barberia, precio_especifico)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE precio_especifico = VALUES(precio_especifico)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_servicio, $id_barberia, $precio_especifico]);
    }
    
    public function removerDeBarberia($id_servicio, $id_barberia) {
        return $this->updateWhere('disponible = 0', 'id_servicio = ? AND id_barberia = ?', [$id_servicio, $id_barberia]);
    }
    
    public function updateBarberiaServicio($id_barberia_servicio, $id_barberia, $data) {
        // Construir query dinámicamente según campos presentes
        $fields = [];
        $values = [];
        
        if (isset($data['nombre'])) {
            // Si se modifica nombre, necesitamos actualizar en servicios_barberia
            // agregando campos personalizados
            $fields[] = "nombre_personalizado = ?";
            $values[] = $data['nombre'];
        }
        
        if (isset($data['descripcion'])) {
            $fields[] = "descripcion_personalizada = ?";
            $values[] = $data['descripcion'];
        }
        
        if (isset($data['duracion_minutos'])) {
            $fields[] = "duracion_personalizada = ?";
            $values[] = $data['duracion_minutos'];
        }
        
        if (isset($data['precio'])) {
            $fields[] = "precio_especifico = ?";
            $values[] = $data['precio'];
        }
        
        if (isset($data['disponible'])) {
            $fields[] = "disponible = ?";
            $values[] = $data['disponible'];
        }
        
        if (empty($fields)) {
            return true; // No hay nada que actualizar
        }
        
        $values[] = $id_barberia_servicio;
        $values[] = $id_barberia;
        
        $sql = "UPDATE servicios_barberia SET " . implode(", ", $fields) . " 
                WHERE id_servicio_barberia = ? AND id_barberia = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }
    
    public function addToBarberia($id_barberia, $id_servicio, $precio) {
        $sql = "INSERT INTO servicios_barberia (id_barberia, id_servicio, precio_especifico, disponible) 
                VALUES (?, ?, ?, 1)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_barberia, $id_servicio, $precio]);
    }
    
    public function deleteFromBarberia($id_barberia_servicio, $id_barberia) {
        $sql = "UPDATE servicios_barberia SET disponible = 0 
                WHERE id_servicio_barberia = ? AND id_barberia = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_barberia_servicio, $id_barberia]);
    }
}
