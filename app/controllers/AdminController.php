<?php
namespace App\Controllers;
use Core\Controller;
use App\Models\Barberia;
use App\Models\Barbero;
use App\Models\Cliente;
use App\Models\Cita;
use App\Models\User;

class AdminController extends Controller {
    
    public function __construct() {
        $this->requireRole(['SUPER_ADMIN']);
    }
    
    public function index() {
        // Redirigir al panel principal de administración
        header('Location: ' . base_url('admin/panel'));
        exit;
    }
    
    public function panel() {
        $barberiaModel = new Barberia();
        $barberoModel = new Barbero();
        $clienteModel = new Cliente();
        $citaModel = new Cita();
        
        $stats = [
            'total_barberias' => count($barberiaModel->getAll()),
            'total_barberos' => count($barberoModel->getAll()),
            'total_clientes' => count($clienteModel->getAll()),
            'citas_hoy' => count($citaModel->getAll(['fecha_desde' => date('Y-m-d'), 'fecha_hasta' => date('Y-m-d')]))
        ];
        
        $title = "Panel de Administración";
        $this->view('admin/panel', compact('title', 'stats'));
    }
    
    // CRUD Barberías
    public function barberias() {
        $barberiaModel = new Barberia();
        $barberias = $barberiaModel->getAll();
        $title = "Gestión de Barberías";
        $this->view('admin/barberias', compact('title', 'barberias'));
    }
    
    public function barberias_form($id = null) {
        $barberiaModel = new Barberia();
        $userModel = new User();
        $barberia = $id ? $barberiaModel->getById($id) : null;
        
        // Obtener usuarios tipo barbero para asignar como dueño
        $barberos_disponibles = $userModel->getByTipo('barbero');
        
        $title = $id ? "Editar Barbería" : "Nueva Barbería";
        $this->view('admin/barberias_form', compact('title', 'barberia', 'barberos_disponibles'));
    }
    
    public function barberias_save() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('admin/barberias'));
            exit;
        }
        
        $barberiaModel = new Barberia();
        $id = $_POST['id_barberia'] ?? null;
        
        $data = [
            'nombre' => $_POST['nombre'],
            'telefono' => $_POST['telefono'] ?? null,
            'email' => $_POST['email'] ?? null,
            'direccion' => $_POST['direccion'] ?? null,
            'ciudad' => $_POST['ciudad'] ?? 'Villahermosa',
            'estado' => $_POST['estado'] ?? 'Tabasco',
            'codigo_postal' => $_POST['codigo_postal'] ?? null,
            'horario_apertura' => $_POST['horario_apertura'] ?? '09:00:00',
            'horario_cierre' => $_POST['horario_cierre'] ?? '20:00:00',
            'dias_laborales' => isset($_POST['dias_laborales']) ? implode(',', $_POST['dias_laborales']) : 'lunes,martes,miercoles,jueves,viernes,sabado',
            'capacidad_maxima' => $_POST['capacidad_maxima'] ?? 1,
            'estado_barberia' => $_POST['estado_barberia'] ?? 'activa',
            'notas' => $_POST['notas'] ?? null
        ];
        
        if ($id) {
            $barberiaModel->update($id, $data);
            // Actualizar dueño
            $id_dueno = !empty($_POST['id_dueno']) ? $_POST['id_dueno'] : null;
            $barberiaModel->updateDueno($id, $id_dueno);
            
            // Cambiar contraseña del dueño si se proporcionó
            if (!empty($_POST['nueva_password']) && !empty($_POST['confirmar_password'])) {
                if ($_POST['nueva_password'] === $_POST['confirmar_password']) {
                    $userModel = new User();
                    $password_hash = password_hash($_POST['nueva_password'], PASSWORD_DEFAULT);
                    $userModel->updatePassword($id_dueno, $password_hash);
                    $_SESSION['mensaje'] = 'Barbería actualizada y contraseña del dueño cambiada exitosamente';
                    $_SESSION['mensaje_tipo'] = 'success';
                    header('Location: ' . base_url('admin/barberias'));
                    exit;
                } else {
                    $_SESSION['mensaje'] = 'Las contraseñas no coinciden';
                    $_SESSION['mensaje_tipo'] = 'danger';
                    header('Location: ' . base_url('admin/barberias_form/' . $id));
                    exit;
                }
            }
        } else {
            $barberiaModel->create($data);
            $nuevo_id = $barberiaModel->getLastInsertId();
            // Asignar dueño si se seleccionó
            if (!empty($_POST['id_dueno']) && $nuevo_id) {
                $barberiaModel->updateDueno($nuevo_id, $_POST['id_dueno']);
            }
        }
        
        header('Location: ' . base_url('admin/barberias'));
        exit;
    }
    
    public function barberias_delete($id) {
        $barberiaModel = new Barberia();
        $barberiaModel->delete($id);
        header('Location: ' . base_url('admin/barberias'));
        exit;
    }
    
    // CRUD Barberos
    public function barberos() {
        $barberoModel = new Barbero();
        $barberos = $barberoModel->getAll();
        $title = "Gestión de Barberos";
        $this->view('admin/barberos', compact('title', 'barberos'));
    }
    
    public function barberos_form($id = null) {
        $barberoModel = new Barbero();
        $barberiaModel = new Barberia();
        $userModel = new User();
        
        $barbero = $id ? $barberoModel->getById($id) : null;
        $barberias = $barberiaModel->getAll();
        $usuarios_barberos = []; // Usuarios con tipo 'barbero' sin asignar
        
        $title = $id ? "Editar Barbero" : "Nuevo Barbero";
        $this->view('admin/barberos_form', compact('title', 'barbero', 'barberias', 'usuarios_barberos'));
    }
    
    // CRUD Clientes
    public function clientes() {
        $clienteModel = new Cliente();
        $clientes = $clienteModel->getAll();
        $title = "Gestión de Clientes";
        $this->view('admin/clientes', compact('title', 'clientes'));
    }
    
    public function clientes_form($id = null) {
        $clienteModel = new Cliente();
        $cliente = $id ? $clienteModel->getById($id) : null;
        $title = $id ? "Editar Cliente" : "Nuevo Cliente";
        $this->view('admin/clientes_form', compact('title', 'cliente'));
    }
    
    // CRUD Citas
    public function citas() {
        $citaModel = new Cita();
        $barberiaModel = new Barberia();
        
        $filters = [];
        if (!empty($_GET['barberia'])) {
            $filters['id_barberia'] = $_GET['barberia'];
        }
        if (!empty($_GET['estatus'])) {
            $filters['estatus'] = $_GET['estatus'];
        }
        if (!empty($_GET['fecha'])) {
            $filters['fecha_desde'] = $_GET['fecha'];
            $filters['fecha_hasta'] = $_GET['fecha'];
        }
        
        $citas = $citaModel->getAll($filters);
        $barberias = $barberiaModel->getAll();
        $title = "Gestión de Citas";
        $this->view('admin/citas', compact('title', 'citas', 'barberias'));
    }
    
    public function citas_form($id = null) {
        $citaModel = new Cita();
        $barberiaModel = new Barberia();
        $clienteModel = new Cliente();
        
        $cita = $id ? $citaModel->getById($id) : null;
        $barberias = $barberiaModel->getAll();
        $clientes = $clienteModel->getAll();
        
        $title = $id ? "Editar Cita" : "Nueva Cita";
        $this->view('admin/citas_form', compact('title', 'cita', 'barberias', 'clientes'));
    }
    
    // GUARDAR Barberos
    public function barberos_save() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('admin/barberos'));
            exit;
        }
        
        $barberoModel = new Barbero();
        $userModel = new User();
        $id = $_POST['id_barbero'] ?? null;
        
        $errors = [];
        
        // Validar email único (solo para nuevos)
        if (!$id) {
            // Verificar si el email existe
            $existingUser = $userModel->findByEmail($_POST['email']);
            if ($existingUser) {
                $errors[] = "El email ya está registrado";
            }
        }
        
        if (!empty($errors)) {
            $_SESSION['mensaje'] = implode(', ', $errors);
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('admin/barberos_form' . ($id ? '/' . $id : '')));
            exit;
        }
        
        // Datos del usuario
        $userData = [
            'nombre' => $_POST['nombre'],
            'apellido' => $_POST['apellido'],
            'email' => $_POST['email'],
            'telefono' => $_POST['telefono'] ?? null,
            'tipo_usuario' => 'barbero'
        ];
        
        if ($id) {
            // Actualizar
            $barbero = $barberoModel->getById($id);
            $userModel->update($barbero['id_usuario'], $userData);
            
            $barberoData = [
                'id_barberia' => $_POST['id_barberia'],
                'especialidades' => $_POST['especialidades'] ?? null,
                'anos_experiencia' => $_POST['anos_experiencia'] ?? 0,
                'horario_inicio' => $_POST['horario_inicio'] ?? '09:00:00',
                'horario_fin' => $_POST['horario_fin'] ?? '18:00:00',
                'estatus' => $_POST['estatus'] ?? 'activo',
                'notas' => $_POST['notas'] ?? null
            ];
            $barberoModel->update($id, $barberoData);
            
            $_SESSION['mensaje'] = 'Barbero actualizado exitosamente';
        } else {
            // Crear
            $userData['password_hash'] = $_POST['password'];
            $userModel->create($userData);
            $id_usuario = $userModel->getLastInsertId();
            
            $barberoData = [
                'id_usuario' => $id_usuario,
                'id_barberia' => $_POST['id_barberia'],
                'especialidades' => $_POST['especialidades'] ?? null,
                'anos_experiencia' => $_POST['anos_experiencia'] ?? 0,
                'horario_inicio' => $_POST['horario_inicio'] ?? '09:00:00',
                'horario_fin' => $_POST['horario_fin'] ?? '18:00:00',
                'estatus' => 'activo',
                'notas' => $_POST['notas'] ?? null
            ];
            $barberoModel->create($barberoData);
            
            $_SESSION['mensaje'] = 'Barbero creado exitosamente';
        }
        
        $_SESSION['mensaje_tipo'] = 'success';
        header('Location: ' . base_url('admin/barberos'));
        exit;
    }

    public function barberos_delete($id) {
        $barberoModel = new Barbero();
        $barberoModel->delete($id);
        $_SESSION['mensaje'] = 'Barbero eliminado exitosamente';
        $_SESSION['mensaje_tipo'] = 'success';
        header('Location: ' . base_url('admin/barberos'));
        exit;
    }

    // GUARDAR Clientes
    public function clientes_save() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('admin/clientes'));
            exit;
        }
        
        $clienteModel = new Cliente();
        $userModel = new User();
        $id = $_POST['id_cliente'] ?? null;
        
        $errors = [];
        
        // Validar email único
        if (!$id) {
            $existingUser = $userModel->findByEmail($_POST['email']);
            if ($existingUser) {
                $errors[] = "El email ya está registrado";
            }
        }
        
        if (!empty($errors)) {
            $_SESSION['mensaje'] = implode(', ', $errors);
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('admin/clientes_form' . ($id ? '/' . $id : '')));
            exit;
        }
        
        $userData = [
            'nombre' => $_POST['nombre'],
            'apellido' => $_POST['apellido'],
            'email' => $_POST['email'],
            'telefono' => $_POST['telefono'] ?? null,
            'tipo_usuario' => 'cliente'
        ];
        
        if ($id) {
            // Actualizar
            $id_usuario = $_POST['id_usuario'];
            $userModel->update($id_usuario, $userData);
            
            $clienteData = [
                'preferencias' => $_POST['preferencias'] ?? null,
                'tipo_cabello' => $_POST['tipo_cabello'] ?? null,
                'alergias' => $_POST['alergias'] ?? null,
                'estado_cliente' => $_POST['estado_cliente'] ?? 'activo',
                'notas' => $_POST['notas'] ?? null
            ];
            $clienteModel->update($id, $clienteData);
            
            $_SESSION['mensaje'] = 'Cliente actualizado exitosamente';
        } else {
            // Crear
            $userData['password_hash'] = $_POST['password'];
            $userModel->create($userData);
            $id_usuario = $userModel->getLastInsertId();
            
            $clienteModel->create([
                'id_usuario' => $id_usuario,
                'preferencias' => $_POST['preferencias'] ?? null,
                'tipo_cabello' => $_POST['tipo_cabello'] ?? null,
                'alergias' => $_POST['alergias'] ?? null,
                'estado_cliente' => 'activo',
                'notas' => $_POST['notas'] ?? null
            ]);
            
            $_SESSION['mensaje'] = 'Cliente creado exitosamente';
        }
        
        $_SESSION['mensaje_tipo'] = 'success';
        header('Location: ' . base_url('admin/clientes'));
        exit;
    }

    public function clientes_delete($id) {
        $clienteModel = new Cliente();
        $clienteModel->delete($id);
        $_SESSION['mensaje'] = 'Cliente eliminado exitosamente';
        $_SESSION['mensaje_tipo'] = 'success';
        header('Location: ' . base_url('admin/clientes'));
        exit;
    }

    // GUARDAR Citas
    public function citas_save() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('admin/citas'));
            exit;
        }
        
        $citaModel = new Cita();
        $id = $_POST['id_cita'] ?? null;
        
        $data = [
            'id_cliente' => $_POST['id_cliente'],
            'id_barbero' => $_POST['id_barbero'],
            'id_barberia' => $_POST['id_barberia'],
            'id_servicio' => $_POST['id_servicio'],
            'fecha_cita' => $_POST['fecha_cita'],
            'hora_inicio' => $_POST['hora_inicio'],
            'hora_fin' => $_POST['hora_fin'],
            'precio_final' => $_POST['precio_final'] ?? null,
            'estatus' => $_POST['estatus'] ?? 'pendiente',
            'notas' => $_POST['notas'] ?? null
        ];
        
        if ($id) {
            $citaModel->update($id, $data);
            $_SESSION['mensaje'] = 'Cita actualizada exitosamente';
        } else {
            $citaModel->create($data);
            $_SESSION['mensaje'] = 'Cita creada exitosamente';
        }
        
        $_SESSION['mensaje_tipo'] = 'success';
        header('Location: ' . base_url('admin/citas'));
        exit;
    }

    public function citas_delete($id) {
        $citaModel = new Cita();
        $citaModel->delete($id);
        $_SESSION['mensaje'] = 'Cita cancelada exitosamente';
        $_SESSION['mensaje_tipo'] = 'success';
        header('Location: ' . base_url('admin/citas'));
        exit;
    }

    // Endpoints AJAX para el formulario de citas
    public function get_barberos_by_barberia($id_barberia) {
        header('Content-Type: application/json');
        $barberoModel = new Barbero();
        $barberos = $barberoModel->getByBarberia($id_barberia);
        echo json_encode($barberos);
        exit;
    }

    public function get_servicios_by_barberia($id_barberia) {
        header('Content-Type: application/json');
        require_once APP_PATH . '/models/Servicio.php';
        $servicioModel = new \App\Models\Servicio();
        $servicios = $servicioModel->getByBarberia($id_barberia);
        echo json_encode($servicios);
        exit;
    }
    
    // Estadísticas y Gráficas
    public function estadisticas() {
        require_once APP_PATH . '/models/Estadistica.php';
        $estadisticaModel = new \App\Models\Estadistica();
        
        $stats = $estadisticaModel->getEstadisticasGenerales();
        $tendencia = $estadisticaModel->getTendenciaIngresos();
        $horas_pico = $estadisticaModel->getHorasPico();
        
        $title = "Estadísticas del Sistema";
        $this->view('admin/estadisticas', compact('title', 'stats', 'tendencia', 'horas_pico'));
    }
    
    // API para datos de gráficas en tiempo real
    public function estadisticas_api() {
        header('Content-Type: application/json');
        
        require_once APP_PATH . '/models/Estadistica.php';
        $estadisticaModel = new \App\Models\Estadistica();
        $tipo = $_GET['tipo'] ?? 'general';
        
        switch ($tipo) {
            case 'ingresos':
                echo json_encode($estadisticaModel->getEstadisticasGenerales()['ingresos_mensuales']);
                break;
            case 'citas':
                echo json_encode($estadisticaModel->getEstadisticasGenerales()['citas_por_mes']);
                break;
            case 'servicios':
                echo json_encode($estadisticaModel->getEstadisticasGenerales()['servicios_populares']);
                break;
            case 'barberias':
                echo json_encode($estadisticaModel->getEstadisticasGenerales()['barberias_ranking']);
                break;
            default:
                echo json_encode($estadisticaModel->getEstadisticasGenerales());
        }
        exit;
    }
}
