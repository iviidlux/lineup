<?php
namespace App\Models;
use Core\Model;

class Barberia extends Model {
    
    protected $table = 'barberias';
    
    public function getAll($soloActivas = false) {
        $sql = "SELECT b.*, u.nombre as dueno_nombre, u.apellido as dueno_apellido, u.email as dueno_email
                FROM barberias b
                LEFT JOIN usuarios u ON b.id_dueno = u.id_usuario";
        
        if ($soloActivas) {
            $sql .= " WHERE b.estado_barberia = 'activa'";
        }
        
        $sql .= " ORDER BY b.id_barberia DESC";
        return $this->db->query($sql)->fetchAll();
    }
    
    public function getById($id) {
        $sql = "SELECT b.*, u.nombre as dueno_nombre, u.apellido as dueno_apellido, u.email as dueno_email
                FROM barberias b
                LEFT JOIN usuarios u ON b.id_dueno = u.id_usuario
                WHERE b.id_barberia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function updateDueno($id_barberia, $id_dueno) {
        $sql = "UPDATE barberias SET id_dueno = ? WHERE id_barberia = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_dueno, $id_barberia]);
    }
    
    public function getWithServices($id) {
        $sql = "SELECT b.*, 
                       GROUP_CONCAT(s.nombre SEPARATOR ', ') as servicios
                FROM barberias b
                LEFT JOIN servicios_barberia sb ON b.id_barberia = sb.id_barberia
                LEFT JOIN servicios s ON sb.id_servicio = s.id_servicio
                WHERE b.id_barberia = ?
                GROUP BY b.id_barberia";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function search($ciudad = null, $estado = null) {
        $sql = "SELECT * FROM barberias WHERE estado_barberia = 'activa'";
        $params = [];
        
        if ($ciudad) {
            $sql .= " AND ciudad LIKE ?";
            $params[] = "%$ciudad%";
        }
        
        if ($estado) {
            $sql .= " AND estado = ?";
            $params[] = $estado;
        }
        
        $sql .= " ORDER BY nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $sql = "INSERT INTO barberias (nombre, telefono, email, direccion, ciudad, estado, 
                codigo_postal, imagen, descripcion, estado_barberia, horario_apertura, horario_cierre, dias_laborales, capacidad_maxima, notas)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['telefono'] ?? null,
            $data['email'] ?? null,
            $data['direccion'] ?? null,
            $data['ciudad'] ?? null,
            $data['estado'] ?? null,
            $data['codigo_postal'] ?? null,
            $data['imagen'] ?? null,
            $data['descripcion'] ?? null,
            $data['estado_barberia'] ?? ($data['estado'] ?? 'activa'),
            $data['horario_apertura'] ?? '09:00:00',
            $data['horario_cierre'] ?? '20:00:00',
            $data['dias_laborales'] ?? 'lunes,martes,miercoles,jueves,viernes,sabado',
            $data['capacidad_maxima'] ?? 1,
            $data['notas'] ?? null
        ]);
    }
    
    public function getLastInsertId() {
        return $this->db->lastInsertId();
    }
    
    public function update($id, $data) {
        $sql = "UPDATE barberias SET 
                nombre = ?, telefono = ?, email = ?, direccion = ?, 
                ciudad = ?, estado = ?, codigo_postal = ?,
                horario_apertura = ?, horario_cierre = ?, dias_laborales = ?,
                capacidad_maxima = ?, estado_barberia = ?, notas = ?
                WHERE id_barberia = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['telefono'] ?? null,
            $data['email'] ?? null,
            $data['direccion'] ?? null,
            $data['ciudad'] ?? null,
            $data['estado'] ?? null,
            $data['codigo_postal'] ?? null,
            $data['horario_apertura'] ?? '09:00:00',
            $data['horario_cierre'] ?? '20:00:00',
            $data['dias_laborales'] ?? 'lunes,martes,miercoles,jueves,viernes,sabado',
            $data['capacidad_maxima'] ?? 1,
            $data['estado_barberia'] ?? 'activa',
            $data['notas'] ?? null,
            $id
        ]);
    }
    
    public function delete($id) {
        return $this->updateWhere("estado_barberia = 'inactiva'", 'id_barberia = ?', [$id]);
    }
    
    public function updatePerfil($id, $data) {
        $sql = "UPDATE barberias SET 
                nombre = ?, telefono = ?, email = ?, direccion = ?, 
                ciudad = ?, estado = ?, codigo_postal = ?, descripcion = ?,
                horario_apertura = ?, horario_cierre = ?, dias_laborales = ?,
                capacidad_maxima = ?, estado_barberia = ?, notas = ?
                WHERE id_barberia = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['telefono'] ?? null,
            $data['email'] ?? null,
            $data['direccion'] ?? null,
            $data['ciudad'] ?? null,
            $data['estado'] ?? null,
            $data['codigo_postal'] ?? null,
            $data['descripcion'] ?? null,
            $data['horario_apertura'] ?? '09:00:00',
            $data['horario_cierre'] ?? '20:00:00',
            $data['dias_laborales'] ?? '',
            $data['capacidad_maxima'] ?? 1,
            $data['estado_barberia'] ?? 'activa',
            $data['notas'] ?? null,
            $id
        ]);
    }
    
    public function updateImagen($id, $ruta) {
        $sql = "UPDATE barberias SET imagen = ? WHERE id_barberia = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$ruta, $id]);
    }
    
    // Métodos para galería de imágenes
    public function getImagenes($id_barberia) {
        $sql = "SELECT * FROM imagenes_barberia WHERE id_barberia = ? ORDER BY es_principal DESC, orden ASC, fecha_subida DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_barberia]);
        return $stmt->fetchAll();
    }
    
    public function getImagenById($id_imagen) {
        $sql = "SELECT * FROM imagenes_barberia WHERE id_imagen = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_imagen]);
        return $stmt->fetch();
    }
    
    public function agregarImagen($id_barberia, $data) {
        $sql = "INSERT INTO imagenes_barberia (id_barberia, ruta, titulo, descripcion, es_principal) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $id_barberia,
            $data['ruta'],
            $data['titulo'] ?? null,
            $data['descripcion'] ?? null,
            $data['es_principal'] ?? 0
        ]);
        
        // Si es principal, actualizar campo imagen en barberias
        if ($data['es_principal']) {
            $this->updateImagen($id_barberia, $data['ruta']);
        }
        
        return $result;
    }
    
    public function eliminarImagen($id_imagen) {
        $sql = "DELETE FROM imagenes_barberia WHERE id_imagen = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_imagen]);
    }
    
    public function marcarImagenPrincipal($id_imagen, $id_barberia) {
        // Quitar principal a todas
        $sql = "UPDATE imagenes_barberia SET es_principal = 0 WHERE id_barberia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_barberia]);
        
        // Marcar la nueva como principal
        $sql = "UPDATE imagenes_barberia SET es_principal = 1 WHERE id_imagen = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_imagen]);
        
        // Actualizar en tabla barberias
        $imagen = $this->getImagenById($id_imagen);
        if ($imagen) {
            $this->updateImagen($id_barberia, $imagen['ruta']);
        }
        
        return true;
    }
    
    public function getBarberos($id_barberia) {
        $sql = "SELECT b.*, u.nombre, u.apellido, u.email, u.telefono
                FROM barberos b
                INNER JOIN usuarios u ON b.id_usuario = u.id_usuario
                WHERE b.id_barberia = ? AND b.estatus = 'activo'
                ORDER BY u.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_barberia]);
        return $stmt->fetchAll();
    }
}
