<?php
namespace App\Models;
use Core\Model;

class User extends Model {
    
    protected $table = 'usuarios';
    
    public function findByEmail(string $email) {
        $sql = "SELECT u.*, 
                       CASE 
                           WHEN u.tipo_usuario = 'admin' THEN 'SUPER_ADMIN'
                           WHEN u.tipo_usuario = 'barbero' THEN 'BARBER_ADMIN'
                           ELSE 'USER'
                       END as role_key,
                       CASE 
                           WHEN u.tipo_usuario = 'admin' THEN 'Administrador'
                           WHEN u.tipo_usuario = 'barbero' THEN 'Barbero'
                           ELSE 'Cliente'
                       END as role_name,
                       b.id_barbero, b.id_barberia,
                       bar.nombre as barbershop_name,
                       c.id_cliente
                FROM usuarios u
                LEFT JOIN barberos b ON u.id_usuario = b.id_usuario AND b.estatus = 'activo'
                LEFT JOIN barberias bar ON b.id_barberia = bar.id_barberia
                LEFT JOIN clientes c ON u.id_usuario = c.id_usuario
                WHERE u.email = ? AND u.activo = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    
    public function getAll() {
        $sql = "SELECT u.*, 
                       CASE 
                           WHEN u.tipo_usuario = 'admin' THEN 'Administrador'
                           WHEN u.tipo_usuario = 'barbero' THEN 'Barbero'
                           ELSE 'Cliente'
                       END as tipo_usuario_nombre
                FROM usuarios u
                WHERE u.activo = 1
                ORDER BY u.id_usuario DESC";
        return $this->db->query($sql)->fetchAll();
    }
    
    public function getByTipo($tipo) {
        $sql = "SELECT * FROM usuarios WHERE tipo_usuario = ? AND activo = 1 ORDER BY nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tipo]);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        return $this->selectById($id, 'id_usuario');
    }
    
    public function create($data) {
        $sql = "INSERT INTO usuarios (nombre, apellido, email, password_hash, telefono, tipo_usuario)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['apellido'],
            $data['email'],
            $data['password_hash'],
            $data['telefono'] ?? null,
            $data['tipo_usuario'] ?? 'cliente'
        ]);
    }
    
    public function getLastInsertId() {
        return $this->db->lastInsertId();
    }
    
    public function update($id, $data) {
        $sql = "UPDATE usuarios SET 
                nombre = ?, apellido = ?, email = ?, telefono = ?, tipo_usuario = ?
                WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['apellido'],
            $data['email'],
            $data['telefono'] ?? null,
            $data['tipo_usuario'] ?? 'cliente',
            $id
        ]);
    }
    
    public function updatePassword($id, $password_hash) {
        return $this->updateWhere('password_hash = ?', 'id_usuario = ?', [$password_hash, $id]);
    }
    
    public function delete($id) {
        return $this->softDelete($id, 'id_usuario');
    }
    
    public function emailExists($email, $exclude_id = null) {
        $sql = "SELECT COUNT(*) as total FROM usuarios WHERE email = ?";
        $params = [$email];
        
        if ($exclude_id) {
            $sql .= " AND id_usuario != ?";
            $params[] = $exclude_id;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }
    
    public function updateUltimoAcceso($id) {
        return $this->updateWhere('ultimo_acceso = NOW()', 'id_usuario = ?', [$id]);
    }
}
