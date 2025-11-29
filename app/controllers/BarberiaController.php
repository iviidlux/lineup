<?php
namespace App\Controllers;
use Core\Controller;
use App\Models\Barberia;
use App\Models\Barbero;
use App\Models\Cita;
use App\Models\Servicio;

class BarberiaController extends Controller {
    
    public function __construct() {
        $this->requireRole(['BARBER_ADMIN', 'SUPER_ADMIN']);
    }
    
    public function index() {
        // Redirigir al panel principal
        header('Location: ' . base_url('barberia/panel'));
        exit;
    }
    
    public function perfil() {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            $_SESSION['mensaje'] = 'No tienes una barbería asignada.';
            $_SESSION['mensaje_tipo'] = 'warning';
            header('Location: ' . base_url());
            exit;
        }
        
        $barberiaModel = new Barberia();
        $barberia = $barberiaModel->getById($barberia_id);
        
        $title = "Editar Perfil - " . $barberia['nombre'];
        $this->view('barberia/perfil', compact('title', 'barberia'));
    }
    
    public function guardar_perfil() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('barberia/perfil'));
            exit;
        }
        
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $barberiaModel = new Barberia();
        
        $data = [
            'nombre' => $_POST['nombre'],
            'telefono' => $_POST['telefono'] ?? null,
            'email' => $_POST['email'] ?? null,
            'direccion' => $_POST['direccion'] ?? null,
            'ciudad' => $_POST['ciudad'] ?? null,
            'estado' => $_POST['estado'] ?? null,
            'codigo_postal' => $_POST['codigo_postal'] ?? null,
            'descripcion' => $_POST['descripcion'] ?? null,
            'horario_apertura' => $_POST['horario_apertura'] ?? '09:00',
            'horario_cierre' => $_POST['horario_cierre'] ?? '20:00',
            'dias_laborales' => isset($_POST['dias_laborales']) ? implode(',', $_POST['dias_laborales']) : '',
            'capacidad_maxima' => $_POST['capacidad_maxima'] ?? 1,
            'estado_barberia' => $_POST['estado_barberia'] ?? 'activa',
            'notas' => $_POST['notas'] ?? null
        ];
        
        $barberiaModel->updatePerfil($barberia_id, $data);
        
        $_SESSION['mensaje'] = 'Perfil actualizado exitosamente';
        $_SESSION['mensaje_tipo'] = 'success';
        header('Location: ' . base_url('barberia/perfil'));
        exit;
    }
    
    public function panel() {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            $_SESSION['mensaje'] = 'No tienes una barbería asignada. Contacta al administrador.';
            $_SESSION['mensaje_tipo'] = 'warning';
            header('Location: ' . base_url());
            exit;
        }
        
        $barberiaModel = new Barberia();
        $citaModel = new Cita();
        
        $barberia = $barberiaModel->getById($barberia_id);
        $barberos = $barberiaModel->getBarberos($barberia_id);
        $citas_hoy = $citaModel->getCitasDelDia($barberia_id, date('Y-m-d'));
        
        // Estadísticas básicas
        $stats = [
            'total_barberos' => count($barberos),
            'citas_hoy' => count($citas_hoy),
            'citas_semana' => count($citaModel->getAll([
                'id_barberia' => $barberia_id,
                'fecha_desde' => date('Y-m-d', strtotime('monday this week')),
                'fecha_hasta' => date('Y-m-d', strtotime('sunday this week'))
            ])),
            'citas_mes' => count($citaModel->getAll([
                'id_barberia' => $barberia_id,
                'fecha_desde' => date('Y-m-01'),
                'fecha_hasta' => date('Y-m-t')
            ]))
        ];
        
        $title = "Panel de " . $barberia['nombre'];
        $this->view('barberia/panel', compact('title', 'barberia', 'barberos', 'citas_hoy', 'stats'));
    }
    
    public function citas() {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $citaModel = new Cita();
        $citas = $citaModel->getAll(['barberia_id' => $barberia_id]);
        
        $title = "Citas de la Barbería";
        $this->view('barberia/citas', compact('title', 'citas'));
    }
    
    public function barberos() {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            $_SESSION['mensaje'] = 'No tienes una barbería asignada. Usuario: ' . ($user['name'] ?? 'desconocido') . ' - Datos: ' . json_encode($user);
            $_SESSION['mensaje_tipo'] = 'warning';
            header('Location: ' . base_url());
            exit;
        }
        
        $barberoModel = new Barbero();
        $barberos = $barberoModel->getByBarberia($barberia_id);
        
        $title = "Barberos";
        $this->view('barberia/barberos', compact('title', 'barberos'));
    }
    
    public function servicios() {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $servicioModel = new Servicio();
        $servicios = $servicioModel->getByBarberia($barberia_id);
        
        $title = "Servicios";
        $this->view('barberia/servicios', compact('title', 'servicios'));
    }
    
    public function imagenes() {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $barberiaModel = new Barberia();
        $barberia = $barberiaModel->getById($barberia_id);
        $imagenes = $barberiaModel->getImagenes($barberia_id);
        
        $title = "Galería de Imágenes - " . $barberia['nombre'];
        $this->view('barberia/galeria', compact('title', 'barberia', 'imagenes'));
    }
    
    public function subir_imagen() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('barberia/imagenes'));
            exit;
        }
        
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            $_SESSION['mensaje'] = 'No tienes permisos para realizar esta acción';
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url());
            exit;
        }
        
        $barberiaModel = new Barberia();
        $barberia = $barberiaModel->getById($barberia_id);
        
        // Verificar si hay imagen recortada (base64)
        $imagen_cropped = $_POST['imagen_cropped'] ?? null;
        
        if (empty($imagen_cropped)) {
            $_SESSION['mensaje'] = 'No se recibió ninguna imagen';
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('barberia/imagenes'));
            exit;
        }
        
        // Decodificar base64
        $imagen_data = explode(',', $imagen_cropped);
        if (count($imagen_data) !== 2) {
            $_SESSION['mensaje'] = 'Formato de imagen inválido (separador)';
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('barberia/imagenes'));
            exit;
        }
        
        $imagen_binaria = base64_decode($imagen_data[1]);
        
        // Validar que se decodificó correctamente
        if ($imagen_binaria === false || strlen($imagen_binaria) < 100) {
            $_SESSION['mensaje'] = 'Error al decodificar la imagen';
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('barberia/imagenes'));
            exit;
        }
        
        // Validar tamaño (máximo 5MB)
        if (strlen($imagen_binaria) > 5 * 1024 * 1024) {
            $_SESSION['mensaje'] = 'La imagen no debe superar los 5MB';
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('barberia/imagenes'));
            exit;
        }
        
        // Crear nombre único basado en el nombre de la barbería
        $nombre_limpio = preg_replace('/[^a-z0-9]+/i', '-', strtolower($barberia['nombre']));
        $nombre_limpio = trim($nombre_limpio, '-');
        $timestamp = time();
        $nombre_archivo = "{$nombre_limpio}-{$timestamp}.jpg";
        
        // Crear directorio si no existe
        $directorio = dirname(__DIR__, 2) . '/assets/img/barberias';
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }
        
        $ruta_destino = $directorio . '/' . $nombre_archivo;
        
        // Debug: verificar permisos
        if (!is_writable($directorio)) {
            $_SESSION['mensaje'] = 'El directorio no tiene permisos de escritura: ' . $directorio;
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('barberia/imagenes'));
            exit;
        }
        
        $bytes_escritos = file_put_contents($ruta_destino, $imagen_binaria);
        
        if ($bytes_escritos !== false) {
            $ruta_relativa = 'assets/img/barberias/' . $nombre_archivo;
            
            // Verificar si es la primera imagen
            $imagenes_existentes = $barberiaModel->getImagenes($barberia_id);
            $es_principal = empty($imagenes_existentes) ? 1 : 0;
            
            // Guardar en tabla imagenes_barberia
            $barberiaModel->agregarImagen($barberia_id, [
                'ruta' => $ruta_relativa,
                'titulo' => $_POST['titulo'] ?? null,
                'descripcion' => $_POST['descripcion'] ?? null,
                'es_principal' => $es_principal
            ]);
            
            // Si es principal, actualizar también en barberias.imagen
            if ($es_principal) {
                $barberiaModel->updateImagen($barberia_id, $ruta_relativa);
            }
            
            $_SESSION['mensaje'] = 'Imagen subida exitosamente';
            $_SESSION['mensaje_tipo'] = 'success';
        } else {
            $_SESSION['mensaje'] = 'Error al guardar la imagen';
            $_SESSION['mensaje_tipo'] = 'danger';
        }
        
        header('Location: ' . base_url('barberia/imagenes'));
        exit;
    }
    
    public function eliminar_imagen($id = null) {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            $_SESSION['mensaje'] = 'No tienes permisos para realizar esta acción';
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url());
            exit;
        }
        
        $barberiaModel = new Barberia();
        
        if ($id) {
            // Eliminar imagen específica de la galería
            $imagen = $barberiaModel->getImagenById($id);
            
            if ($imagen && $imagen['id_barberia'] == $barberia_id) {
                // Eliminar archivo físico
                $ruta_archivo = dirname(__DIR__, 2) . '/' . $imagen['ruta'];
                if (file_exists($ruta_archivo)) {
                    unlink($ruta_archivo);
                }
                
                // Eliminar de BD
                $barberiaModel->eliminarImagen($id);
                
                // Si era principal, asignar otra como principal
                if ($imagen['es_principal']) {
                    $imagenes = $barberiaModel->getImagenes($barberia_id);
                    if (!empty($imagenes)) {
                        $barberiaModel->marcarImagenPrincipal($imagenes[0]['id_imagen'], $barberia_id);
                    } else {
                        $barberiaModel->updateImagen($barberia_id, null);
                    }
                }
                
                $_SESSION['mensaje'] = 'Imagen eliminada exitosamente';
                $_SESSION['mensaje_tipo'] = 'success';
            }
        } else {
            // Comportamiento anterior: eliminar imagen principal de barberias
            $barberia = $barberiaModel->getById($barberia_id);
            if (!empty($barberia['imagen'])) {
                $ruta_archivo = dirname(__DIR__, 2) . '/' . $barberia['imagen'];
                if (file_exists($ruta_archivo)) {
                    unlink($ruta_archivo);
                }
                $barberiaModel->updateImagen($barberia_id, null);
                $_SESSION['mensaje'] = 'Imagen eliminada exitosamente';
                $_SESSION['mensaje_tipo'] = 'success';
            }
        }
        
        header('Location: ' . base_url('barberia/imagenes'));
        exit;
    }
    
    public function imagen_principal($id) {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $barberiaModel = new Barberia();
        $imagen = $barberiaModel->getImagenById($id);
        
        if ($imagen && $imagen['id_barberia'] == $barberia_id) {
            $barberiaModel->marcarImagenPrincipal($id, $barberia_id);
            $_SESSION['mensaje'] = 'Imagen marcada como principal';
            $_SESSION['mensaje_tipo'] = 'success';
        }
        
        header('Location: ' . base_url('barberia/imagenes'));
        exit;
    }
    
    public function migrar_imagen() {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $barberiaModel = new Barberia();
        $barberia = $barberiaModel->getById($barberia_id);
        
        if (!empty($barberia['imagen'])) {
            // Construir ruta correcta
            $ruta = $barberia['imagen'];
            if (strpos($ruta, 'assets/') !== 0 && strpos($ruta, '/') === false) {
                $ruta = 'assets/img/' . $ruta;
            }
            
            // Migrar imagen a la nueva tabla
            $barberiaModel->agregarImagen($barberia_id, [
                'ruta' => $ruta,
                'titulo' => 'Imagen principal',
                'es_principal' => 1
            ]);
            
            // Actualizar la ruta en barberias también
            $barberiaModel->updateImagen($barberia_id, $ruta);
            
            $_SESSION['mensaje'] = 'Imagen migrada a la galería';
            $_SESSION['mensaje_tipo'] = 'success';
        }
        
        header('Location: ' . base_url('barberia/imagenes'));
        exit;
    }
    
    public function barbero_form($id = null) {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $barberoModel = new Barbero();
        $barbero = $id ? $barberoModel->getById($id) : null;
        
        // Verificar que el barbero pertenece a esta barbería
        if ($barbero && $barbero['id_barberia'] != $barberia_id) {
            $_SESSION['mensaje'] = 'No tienes permisos para editar este barbero';
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('barberia/barberos'));
            exit;
        }
        
        $title = $id ? 'Editar Barbero' : 'Agregar Barbero';
        $this->view('barberia/barbero_form', compact('title', 'barbero', 'barberia_id'));
    }
    
    public function barbero_save() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('barberia/barberos'));
            exit;
        }
        
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $barberoModel = new Barbero();
        $userModel = new \App\Models\User();
        
        $id_barbero = $_POST['id_barbero'] ?? null;
        
        // Si es actualización de barbero existente
        if ($id_barbero) {
            $barbero = $barberoModel->getById($id_barbero);
            
            if (!$barbero || $barbero['id_barberia'] != $barberia_id) {
                $_SESSION['mensaje'] = 'No tienes permisos para editar este barbero';
                $_SESSION['mensaje_tipo'] = 'danger';
                header('Location: ' . base_url('barberia/barberos'));
                exit;
            }
            
            $data = [
                'especialidades' => $_POST['especialidades'] ?? null,
                'horario_trabajo' => $_POST['horario_trabajo'] ?? null,
                'estatus' => $_POST['estatus'] ?? 'activo',
                'comision_porcentaje' => $_POST['comision_porcentaje'] ?? 0
            ];
            
            $barberoModel->update($id_barbero, $data);
            
            // Actualizar datos del usuario
            if (isset($_POST['nombre'])) {
                $userModel->update($barbero['id_usuario'], [
                    'nombre' => $_POST['nombre'],
                    'apellido' => $_POST['apellido'],
                    'telefono' => $_POST['telefono']
                ]);
            }
            
            $_SESSION['mensaje'] = 'Barbero actualizado exitosamente';
        } else {
            // Crear nuevo barbero y usuario
            $email = $_POST['email'];
            
            if ($userModel->emailExists($email)) {
                $_SESSION['mensaje'] = 'El email ya está registrado';
                $_SESSION['mensaje_tipo'] = 'danger';
                header('Location: ' . base_url('barberia/barbero_form'));
                exit;
            }
            
            // Crear usuario
            $userData = [
                'nombre' => $_POST['nombre'],
                'apellido' => $_POST['apellido'],
                'email' => $email,
                'telefono' => $_POST['telefono'] ?? null,
                'password_hash' => $_POST['password'] ?? '123456',
                'tipo_usuario' => 'barbero'
            ];
            
            if ($userModel->create($userData)) {
                $id_usuario = $userModel->getLastInsertId();
                
                // Crear barbero
                $barberoData = [
                    'id_usuario' => $id_usuario,
                    'id_barberia' => $barberia_id,
                    'especialidades' => $_POST['especialidades'] ?? null,
                    'horario_trabajo' => $_POST['horario_trabajo'] ?? null,
                    'comision_porcentaje' => $_POST['comision_porcentaje'] ?? 0
                ];
                
                $barberoModel->create($barberoData);
                $_SESSION['mensaje'] = 'Barbero agregado exitosamente';
            } else {
                $_SESSION['mensaje'] = 'Error al crear el barbero';
                $_SESSION['mensaje_tipo'] = 'danger';
            }
        }
        
        $_SESSION['mensaje_tipo'] = 'success';
        header('Location: ' . base_url('barberia/barberos'));
        exit;
    }
    
    public function servicio_form($id = null) {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $servicioModel = new Servicio();
        
        // Obtener servicio si es edición
        $servicio = null;
        if ($id) {
            $servicios = $servicioModel->getByBarberia($barberia_id);
            foreach ($servicios as $s) {
                if ($s['id_barberia_servicio'] == $id) {
                    $servicio = $s;
                    break;
                }
            }
        }
        
        $title = $id ? 'Editar Servicio' : 'Agregar Servicio';
        $this->view('barberia/servicio_form', compact('title', 'servicio', 'barberia_id'));
    }
    
    public function servicio_save() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('barberia/servicios'));
            exit;
        }
        
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $servicioModel = new Servicio();
        $id = $_POST['id_barberia_servicio'] ?? null;
        
        if ($id) {
            // Actualizar servicio existente con todos los campos
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'] ?? null,
                'duracion_minutos' => $_POST['duracion_minutos'],
                'precio' => $_POST['precio'],
                'disponible' => isset($_POST['disponible']) ? 1 : 0
            ];
            
            $servicioModel->updateBarberiaServicio($id, $barberia_id, $data);
            $_SESSION['mensaje'] = 'Servicio actualizado exitosamente';
        } else {
            // Agregar nuevo servicio a la barbería
            $id_servicio = $_POST['id_servicio'];
            $precio = $_POST['precio'];
            
            $servicioModel->addToBarberia($barberia_id, $id_servicio, $precio);
            $_SESSION['mensaje'] = 'Servicio agregado exitosamente';
        }
        
        $_SESSION['mensaje_tipo'] = 'success';
        header('Location: ' . base_url('barberia/servicios'));
        exit;
    }
    
    public function eliminar_servicio($id) {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $servicioModel = new Servicio();
        $servicioModel->deleteFromBarberia($id, $barberia_id);
        
        $_SESSION['mensaje'] = 'Servicio eliminado exitosamente';
        $_SESSION['mensaje_tipo'] = 'success';
        header('Location: ' . base_url('barberia/servicios'));
        exit;
    }
    
    public function invitar_barbero() {
        // Redirigir al formulario de agregar barbero
        header('Location: ' . base_url('barberia/barbero_form'));
        exit;
    }
    
    public function barbero_perfil($id) {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $barberoModel = new Barbero();
        $citaModel = new Cita();
        
        $barbero = $barberoModel->getById($id);
        
        if (!$barbero || $barbero['id_barberia'] != $barberia_id) {
            $_SESSION['mensaje'] = 'Barbero no encontrado';
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('barberia/barberos'));
            exit;
        }
        
        // Obtener estadísticas del barbero
        $stats = [
            'total_citas' => count($citaModel->getAll(['id_barbero' => $id])),
            'citas_mes' => count($citaModel->getAll([
                'id_barbero' => $id,
                'fecha_desde' => date('Y-m-01'),
                'fecha_hasta' => date('Y-m-t')
            ])),
            'citas_completadas' => count($citaModel->getAll([
                'id_barbero' => $id,
                'estatus' => 'completada'
            ]))
        ];
        
        // Obtener próximas citas
        $proximas_citas = $citaModel->getAll([
            'id_barbero' => $id,
            'fecha_desde' => date('Y-m-d')
        ]);
        
        $title = 'Perfil de ' . $barbero['nombre'];
        $this->view('barberia/barbero_perfil', compact('title', 'barbero', 'stats', 'proximas_citas'));
    }
    
    public function perfil_barbero($id) {
        // Alias para barbero_perfil
        $this->barbero_perfil($id);
    }
    
    public function horario_barbero($id) {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $barberoModel = new Barbero();
        $barbero = $barberoModel->getById($id);
        
        if (!$barbero || $barbero['id_barberia'] != $barberia_id) {
            $_SESSION['mensaje'] = 'Barbero no encontrado';
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('barberia/barberos'));
            exit;
        }
        
        $title = 'Horario de ' . $barbero['nombre'];
        $this->view('barberia/horario_barbero', compact('title', 'barbero'));
    }
    
    public function guardar_horario() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('barberia/barberos'));
            exit;
        }
        
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            header('Location: ' . base_url());
            exit;
        }
        
        $id_barbero = $_POST['id_barbero'];
        $barberoModel = new Barbero();
        $barbero = $barberoModel->getById($id_barbero);
        
        if (!$barbero || $barbero['id_barberia'] != $barberia_id) {
            $_SESSION['mensaje'] = 'No tienes permisos';
            $_SESSION['mensaje_tipo'] = 'danger';
            header('Location: ' . base_url('barberia/barberos'));
            exit;
        }
        
        $data = [
            'horario_inicio' => $_POST['horario_inicio'] ?? '09:00:00',
            'horario_fin' => $_POST['horario_fin'] ?? '18:00:00',
            'dias_trabajo' => isset($_POST['dias_trabajo']) ? implode(',', $_POST['dias_trabajo']) : '',
            'horario_trabajo' => $_POST['horario_trabajo'] ?? null
        ];
        
        $barberoModel->update($id_barbero, $data);
        
        $_SESSION['mensaje'] = 'Horario actualizado exitosamente';
        $_SESSION['mensaje_tipo'] = 'success';
        header('Location: ' . base_url('barberia/barberos'));
        exit;
    }
    
    // Estadísticas y Gráficas de la Barbería
    public function estadisticas() {
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            $_SESSION['mensaje'] = 'No tienes una barbería asignada.';
            $_SESSION['mensaje_tipo'] = 'warning';
            header('Location: ' . base_url());
            exit;
        }
        
        require_once APP_PATH . '/models/Estadistica.php';
        $barberiaModel = new Barberia();
        $estadisticaModel = new \App\Models\Estadistica();
        
        $barberia = $barberiaModel->getById($barberia_id);
        $stats = $estadisticaModel->getEstadisticasBarberia($barberia_id);
        $tendencia = $estadisticaModel->getTendenciaIngresos($barberia_id);
        $horas_pico = $estadisticaModel->getHorasPico($barberia_id);
        
        $title = "Estadísticas - " . $barberia['nombre'];
        $this->view('barberia/estadisticas', compact('title', 'barberia', 'stats', 'tendencia', 'horas_pico'));
    }
    
    // API para datos de gráficas en tiempo real
    public function estadisticas_api() {
        header('Content-Type: application/json');
        
        $user = $this->user();
        $barberia_id = $user['barbershop_id'] ?? null;
        
        if (!$barberia_id) {
            echo json_encode(['error' => 'No autorizado']);
            exit;
        }
        
        require_once APP_PATH . '/models/Estadistica.php';
        $estadisticaModel = new \App\Models\Estadistica();
        $tipo = $_GET['tipo'] ?? 'general';
        
        switch ($tipo) {
            case 'ingresos':
                echo json_encode($estadisticaModel->getEstadisticasBarberia($barberia_id)['ingresos_mensuales']);
                break;
            case 'citas':
                echo json_encode($estadisticaModel->getEstadisticasBarberia($barberia_id)['citas_por_mes']);
                break;
            case 'servicios':
                echo json_encode($estadisticaModel->getEstadisticasBarberia($barberia_id)['servicios_populares']);
                break;
            case 'barberos':
                echo json_encode($estadisticaModel->getEstadisticasBarberia($barberia_id)['barberos_ranking']);
                break;
            default:
                echo json_encode($estadisticaModel->getEstadisticasBarberia($barberia_id));
        }
        exit;
    }
}
