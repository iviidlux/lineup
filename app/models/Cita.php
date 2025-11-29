<?php
namespace App\Models;
use Core\Model;

class Cita extends Model {
    
    protected $table = 'citas';
    
    public function getAll($filtros = []) {
        $sql = "SELECT cit.id_cita, cit.id_cliente, cit.id_barbero, cit.id_barberia, cit.id_servicio,
                       cit.fecha_cita as fecha, cit.hora_inicio, cit.hora_fin, cit.estatus, 
                       cit.precio_final as precio_total, cit.notas,
                       cli_u.nombre as cliente_nombre, cli_u.apellido as cliente_apellido,
                       cli_u.telefono as cliente_telefono,
                       bar_u.nombre as barbero_nombre, bar_u.apellido as barbero_apellido,
                       b.nombre as barberia_nombre,
                       s.nombre as servicio_nombre, s.duracion_minutos
                FROM citas cit
                INNER JOIN clientes cli ON cit.id_cliente = cli.id_cliente
                INNER JOIN usuarios cli_u ON cli.id_usuario = cli_u.id_usuario
                INNER JOIN barberos bar ON cit.id_barbero = bar.id_barbero
                INNER JOIN usuarios bar_u ON bar.id_usuario = bar_u.id_usuario
                INNER JOIN barberias b ON cit.id_barberia = b.id_barberia
                INNER JOIN servicios s ON cit.id_servicio = s.id_servicio
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filtros['id_barberia'])) {
            $sql .= " AND cit.id_barberia = ?";
            $params[] = $filtros['id_barberia'];
        }
        
        if (!empty($filtros['id_barbero'])) {
            $sql .= " AND cit.id_barbero = ?";
            $params[] = $filtros['id_barbero'];
        }
        
        if (!empty($filtros['id_cliente'])) {
            $sql .= " AND cit.id_cliente = ?";
            $params[] = $filtros['id_cliente'];
        }
        
        if (!empty($filtros['fecha_desde'])) {
            $sql .= " AND cit.fecha_cita >= ?";
            $params[] = $filtros['fecha_desde'];
        }
        
        if (!empty($filtros['fecha_hasta'])) {
            $sql .= " AND cit.fecha_cita <= ?";
            $params[] = $filtros['fecha_hasta'];
        }
        
        if (!empty($filtros['estatus'])) {
            $sql .= " AND cit.estatus = ?";
            $params[] = $filtros['estatus'];
        }
        
        $sql .= " ORDER BY cit.fecha_cita DESC, cit.hora_inicio DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $sql = "SELECT cit.*, 
                       cli.id_usuario as cliente_usuario_id,
                       cli_u.nombre as cliente_nombre, cli_u.apellido as cliente_apellido,
                       cli_u.email as cliente_email, cli_u.telefono as cliente_telefono,
                       bar_u.nombre as barbero_nombre, bar_u.apellido as barbero_apellido,
                       b.nombre as barberia_nombre, b.direccion as barberia_direccion,
                       s.nombre as servicio_nombre, s.descripcion as servicio_descripcion,
                       s.duracion_minutos
                FROM citas cit
                INNER JOIN clientes cli ON cit.id_cliente = cli.id_cliente
                INNER JOIN usuarios cli_u ON cli.id_usuario = cli_u.id_usuario
                INNER JOIN barberos bar ON cit.id_barbero = bar.id_barbero
                INNER JOIN usuarios bar_u ON bar.id_usuario = bar_u.id_usuario
                INNER JOIN barberias b ON cit.id_barberia = b.id_barberia
                INNER JOIN servicios s ON cit.id_servicio = s.id_servicio
                WHERE cit.id_cita = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $sql = "INSERT INTO citas (id_cliente, id_barbero, id_barberia, id_servicio,
                fecha_cita, hora_inicio, hora_fin, precio_final, notas)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['id_cliente'],
            $data['id_barbero'],
            $data['id_barberia'],
            $data['id_servicio'],
            $data['fecha_cita'],
            $data['hora_inicio'],
            $data['hora_fin'],
            $data['precio_final'] ?? null,
            $data['notas'] ?? null
        ]);
    }
    
    public function update($id, $data) {
        // Si solo se actualiza el estatus
        if (count($data) === 1 && isset($data['estatus'])) {
            return $this->updateEstatus($id, $data['estatus']);
        }
        
        $sql = "UPDATE citas SET 
                id_barbero = ?, id_servicio = ?,
                fecha_cita = ?, hora_inicio = ?, hora_fin = ?,
                estatus = ?, precio_final = ?, notas = ?
                WHERE id_cita = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['id_barbero'],
            $data['id_servicio'],
            $data['fecha_cita'],
            $data['hora_inicio'],
            $data['hora_fin'],
            $data['estatus'] ?? 'pendiente',
            $data['precio_final'] ?? null,
            $data['notas'] ?? null,
            $id
        ]);
    }
    
    public function updateEstatus($id, $estatus) {
        return $this->updateWhere('estatus = ?', 'id_cita = ?', [$estatus, $id]);
    }
    
    public function delete($id) {
        return $this->updateWhere("estatus = 'cancelada'", 'id_cita = ?', [$id]);
    }
    
    public function verificarDisponibilidad($id_barbero, $fecha, $hora_inicio, $hora_fin, $id_cita_excluir = null) {
        $sql = "SELECT COUNT(*) as total FROM citas 
                WHERE id_barbero = ? 
                AND fecha_cita = ? 
                AND estatus NOT IN ('cancelada', 'no_asistio')
                AND (
                    (hora_inicio < ? AND hora_fin > ?) OR
                    (hora_inicio >= ? AND hora_inicio < ?)
                )";
        
        $params = [$id_barbero, $fecha, $hora_fin, $hora_inicio, $hora_inicio, $hora_fin];
        
        if ($id_cita_excluir) {
            $sql .= " AND id_cita != ?";
            $params[] = $id_cita_excluir;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['total'] == 0;
    }
    
    public function getCitasDelDia($id_barberia, $fecha) {
        $sql = "SELECT cit.*, 
                       cit.fecha_cita as fecha,
                       cit.precio_final as precio_total,
                       cli_u.nombre as cliente_nombre, cli_u.apellido as cliente_apellido,
                       bar_u.nombre as barbero_nombre, bar_u.apellido as barbero_apellido,
                       s.nombre as servicio_nombre
                FROM citas cit
                INNER JOIN clientes cli ON cit.id_cliente = cli.id_cliente
                INNER JOIN usuarios cli_u ON cli.id_usuario = cli_u.id_usuario
                INNER JOIN barberos bar ON cit.id_barbero = bar.id_barbero
                INNER JOIN usuarios bar_u ON bar.id_usuario = bar_u.id_usuario
                INNER JOIN servicios s ON cit.id_servicio = s.id_servicio
                WHERE cit.id_barberia = ? AND cit.fecha_cita = ?
                AND cit.estatus NOT IN ('cancelada', 'no_asistio')
                ORDER BY cit.hora_inicio";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_barberia, $fecha]);
        return $stmt->fetchAll();
    }
}
