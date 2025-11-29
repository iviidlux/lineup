<?php
namespace App\Controllers;
use Core\Controller;
use App\Models\Cliente;
use App\Models\Cita;
use App\Models\Barberia;

class ClienteController extends Controller {
    
    public function __construct() {
        $this->requireRole(['USER', 'BARBER_ADMIN', 'SUPER_ADMIN']);
    }
    
    public function panel() {
        $user = $this->user();
        $cliente_id = $user['cliente_id'] ?? null;
        
        if (!$cliente_id) {
            $title = "Mi Panel";
            $this->view('cliente/panel', compact('title'));
            return;
        }
        
        $clienteModel = new Cliente();
        $citaModel = new Cita();
        
        $cliente = $clienteModel->getById($cliente_id);
        $citas = $clienteModel->getCitas($cliente_id, 10);
        
        $title = "Mi Panel";
        $this->view('cliente/panel', compact('title', 'cliente', 'citas'));
    }
    
    public function citas() {
        $user = $this->user();
        $cliente_id = $user['cliente_id'] ?? null;
        
        if (!$cliente_id) {
            header('Location: ' . base_url('cliente/panel'));
            exit;
        }
        
        $filtro = $_GET['filtro'] ?? 'proximas';
        
        $citaModel = new Cita();
        $filters = ['id_cliente' => $cliente_id];
        
        $today = date('Y-m-d');
        switch ($filtro) {
            case 'pasadas':
                $filters['fecha_hasta'] = $today;
                $filters['estatus'] = 'completada';
                break;
            case 'canceladas':
                $filters['estatus'] = 'cancelada';
                break;
            default: // proximas
                $filters['fecha_desde'] = $today;
                break;
        }
        
        $citas = $citaModel->getAll($filters);
        
        $title = "Mis Citas";
        $this->view('cliente/citas', compact('title', 'citas', 'filtro'));
    }
    
    public function agendar($barberia_id = null) {
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $barberiaModel = new Barberia();
        $barberia = $barberiaModel->getById($barberia_id);
        
        if (!$barberia) {
            header('Location: ' . base_url());
            exit;
        }
        
        $barberos = $barberiaModel->getBarberos($barberia_id);
        
        $servicioModel = new \App\Models\Servicio();
        $servicios = $servicioModel->getByBarberia($barberia_id);
        
        $title = "Agendar Cita en " . $barberia['nombre'];
        $this->view('cliente/agendar', compact('title', 'barberia', 'barberos', 'servicios'));
    }
    
    public function guardar_cita() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url());
            exit;
        }
        
        $user = $this->user();
        $cliente_id = $user['cliente_id'] ?? null;
        
        if (!$cliente_id) {
            $_SESSION['mensaje'] = 'Debes iniciar sesión para agendar una cita';
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('auth/login'));
            exit;
        }
        
        $citaModel = new Cita();
        $servicioModel = new \App\Models\Servicio();
        
        // Obtener servicio para calcular duración
        $servicio = $servicioModel->getById($_POST['id_servicio']);
        $duracion = $servicio['duracion_minutos'] ?? 30;
        
        // Calcular hora de fin
        $hora_inicio = $_POST['hora_inicio'] . ':00';
        $hora_fin = date('H:i:s', strtotime($hora_inicio) + ($duracion * 60));
        
        $data = [
            'id_cliente' => $cliente_id,
            'id_barbero' => $_POST['id_barbero'],
            'id_barberia' => $_POST['id_barberia'],
            'id_servicio' => $_POST['id_servicio'],
            'fecha_cita' => $_POST['fecha_cita'],
            'hora_inicio' => $hora_inicio,
            'hora_fin' => $hora_fin,
            'precio_final' => $servicio['precio'] ?? 0,
            'notas' => $_POST['notas'] ?? null
        ];
        
        // Verificar disponibilidad
        if ($citaModel->verificarDisponibilidad($_POST['id_barbero'], $_POST['fecha_cita'], $hora_inicio, $hora_fin)) {
            $citaModel->create($data);
            $_SESSION['mensaje'] = '¡Cita agendada exitosamente! Te esperamos.';
            $_SESSION['mensaje_tipo'] = 'success';
            header('Location: ' . base_url('cliente/citas'));
        } else {
            $_SESSION['mensaje'] = 'Lo sentimos, ese horario ya no está disponible. Por favor selecciona otro.';
            $_SESSION['mensaje_tipo'] = 'warning';
            header('Location: ' . base_url('cliente/agendar/' . $_POST['id_barberia']));
        }
        exit;
    }
    
    public function cancelar_cita($id) {
        $user = $this->user();
        $cliente_id = $user['cliente_id'] ?? null;
        
        if (!$cliente_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $citaModel = new Cita();
        $cita = $citaModel->getById($id);
        
        if ($cita && $cita['id_cliente'] == $cliente_id) {
            $citaModel->update($id, ['estatus' => 'cancelada']);
            $_SESSION['mensaje'] = 'Cita cancelada exitosamente';
            $_SESSION['mensaje_tipo'] = 'success';
        } else {
            $_SESSION['mensaje'] = 'No se pudo cancelar la cita';
            $_SESSION['mensaje_tipo'] = 'danger';
        }
        
        header('Location: ' . base_url('cliente/citas'));
        exit;
    }
}
