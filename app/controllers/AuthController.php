<?php
namespace App\Controllers;
use Core\Controller;
use App\Models\User;

class AuthController extends Controller {

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            // Verificar contraseña
            $passwordValid = false;
            if ($user) {
                // Si la contraseña guardada NO es un hash (para desarrollo)
                if ($user['password_hash'] === $password) {
                    $passwordValid = true;
                }
                // Si la contraseña está hasheada (para producción)
                elseif (password_verify($password, $user['password_hash'])) {
                    $passwordValid = true;
                }
            }

            if ($user && $passwordValid) {
                // Actualizar último acceso
                $userModel->updateUltimoAcceso($user['id_usuario']);
                
                $_SESSION['user'] = [
                    'id' => $user['id_usuario'],
                    'name' => $user['nombre'] . ' ' . $user['apellido'],
                    'nombre' => $user['nombre'],
                    'apellido' => $user['apellido'],
                    'email' => $user['email'],
                    'telefono' => $user['telefono'],
                    'role_key' => $user['role_key'],
                    'role_name' => $user['role_name'],
                    'tipo_usuario' => $user['tipo_usuario'],
                    'barbershop_id' => $user['id_barberia'] ?? null,
                    'barbershop_name' => $user['barbershop_name'] ?? null,
                    'barbero_id' => $user['id_barbero'] ?? null,
                    'cliente_id' => $user['id_cliente'] ?? null,
                ];

                // Redirect by role
                switch ($user['role_key']) {
                    case 'SUPER_ADMIN':
                        header('Location: ' . base_url('admin/panel'));
                        break;
                    case 'BARBER_ADMIN':
                        header('Location: ' . base_url('barberia/panel'));
                        break;
                    default:
                        header('Location: ' . base_url('cliente/panel'));
                }
                exit;
            }

            $error = "Credenciales inválidas.";
            $title = "Iniciar sesión";
            $this->view('auth/login', compact('title', 'error'));
            return;
        }

        $title = "Iniciar sesión";
        $this->view('auth/login', compact('title'));
    }

    public function logout() {
        session_destroy();
        header('Location: ' . base_url());
        exit;
    }
    
    public function signup() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $apellido = trim($_POST['apellido'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            $errors = [];
            
            // Validaciones
            if (empty($nombre)) $errors[] = "El nombre es requerido";
            if (empty($apellido)) $errors[] = "El apellido es requerido";
            if (empty($email)) $errors[] = "El email es requerido";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email inválido";
            if (empty($password)) $errors[] = "La contraseña es requerida";
            if (strlen($password) < 6) $errors[] = "La contraseña debe tener al menos 6 caracteres";
            if ($password !== $confirm_password) $errors[] = "Las contraseñas no coinciden";
            
            $userModel = new User();
            if ($userModel->emailExists($email)) {
                $errors[] = "El email ya está registrado";
            }
            
            if (empty($errors)) {
                // Para desarrollo: guardar sin hash
                // Para producción: descomentar la siguiente línea
                // $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $password_hash = $password;
                
                $userData = [
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'email' => $email,
                    'telefono' => $telefono,
                    'password_hash' => $password_hash,
                    'tipo_usuario' => 'cliente'
                ];
                
                if ($userModel->create($userData)) {
                    $id_usuario = $userModel->getLastInsertId();
                    
                    // Crear registro de cliente
                    require_once APP_PATH . '/models/Cliente.php';
                    $clienteModel = new \App\Models\Cliente();
                    $clienteModel->create(['id_usuario' => $id_usuario]);
                    
                    $success = "Cuenta creada exitosamente. Ya puedes iniciar sesión.";
                    $title = "Registro exitoso";
                    $this->view('auth/signup', compact('title', 'success'));
                    return;
                }
                $errors[] = "Error al crear la cuenta";
            }
            
            $title = "Crear cuenta";
            $this->view('auth/signup', compact('title', 'errors', 'nombre', 'apellido', 'email', 'telefono'));
            return;
        }
        
        $title = "Crear cuenta";
        $this->view('auth/signup', compact('title'));
    }
}
