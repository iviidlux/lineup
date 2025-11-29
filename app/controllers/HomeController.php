<?php
namespace App\Controllers;
use Core\Controller;
use App\Models\Barberia;
use App\Models\Barbero;
use App\Models\Servicio;

class HomeController extends Controller {
    public function index() {
        $barberiaModel = new Barberia();
        $servicioModel = new Servicio();
        
        // Obtener filtros de la URL
        $filtro_tipo = $_GET['tipo'] ?? '';
        $precio_min = isset($_GET['precio_min']) && is_numeric($_GET['precio_min']) ? (float)$_GET['precio_min'] : null;
        $precio_max = isset($_GET['precio_max']) && is_numeric($_GET['precio_max']) ? (float)$_GET['precio_max'] : null;
        $servicio_id = isset($_GET['servicio']) && is_numeric($_GET['servicio']) ? (int)$_GET['servicio'] : null;
        
        // Obtener todas las barberías activas
        $barberias = $barberiaModel->getAll(true);
        
        // Filtrar por tipo de establecimiento
        if (!empty($filtro_tipo)) {
            $barberias = array_filter($barberias, function($b) use ($filtro_tipo) {
                return stripos($b['tipo_establecimiento'] ?? '', $filtro_tipo) !== false;
            });
        }
        
        // Filtrar por servicio específico
        if ($servicio_id) {
            $barberias = array_filter($barberias, function($b) use ($servicioModel, $servicio_id) {
                $servicios = $servicioModel->getByBarberia($b['id_barberia']);
                foreach ($servicios as $servicio) {
                    if ($servicio['id_servicio'] == $servicio_id) {
                        return true;
                    }
                }
                return false;
            });
        }
        
        // Filtrar por rango de precio
        if ($precio_min !== null || $precio_max !== null) {
            $barberias = array_filter($barberias, function($b) use ($servicioModel, $precio_min, $precio_max) {
                $servicios = $servicioModel->getByBarberia($b['id_barberia']);
                foreach ($servicios as $servicio) {
                    $precio = (float)$servicio['precio'];
                    if ($precio_min !== null && $precio < $precio_min) continue;
                    if ($precio_max !== null && $precio > $precio_max) continue;
                    return true; // Si al menos un servicio está en el rango
                }
                return false;
            });
        }
        
        // Obtener todos los servicios únicos para el filtro
        $todos_servicios = $servicioModel->getAll();
        
        // Agregar imágenes de galería a cada barbería
        foreach ($barberias as &$barberia) {
            $barberia['imagenes'] = $barberiaModel->getImagenes($barberia['id_barberia']);
        }
        unset($barberia); // Romper referencia
        
        $title = "LineUp — Barberías en Villahermosa";
        $this->view('home/index', compact('title', 'barberias', 'todos_servicios', 'filtro_tipo', 'precio_min', 'precio_max', 'servicio_id'));
    }
    
    public function barberia($id) {
        $barberiaModel = new Barberia();
        $barberoModel = new Barbero();
        $servicioModel = new Servicio();
        
        $barberia = $barberiaModel->getById($id);
        
        if (!$barberia) {
            header('Location: ' . base_url());
            exit;
        }
        
        $servicios = $servicioModel->getByBarberia($id);
        $barberos = $barberoModel->getByBarberia($id);
        $imagenes = $barberiaModel->getImagenes($id);
        
        $title = $barberia['nombre'];
        $this->view('home/barberia', compact('title', 'barberia', 'servicios', 'barberos', 'imagenes'));
    }
}
