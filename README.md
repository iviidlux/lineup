# LineUp - Sistema de Gestión de Barberías

Sistema completo de gestión de barberías desarrollado con arquitectura MVC en PHP puro, Bootstrap 5 y MySQL.

## 🚀 Características

- **Arquitectura MVC**: Separación clara de Modelo, Vista y Controlador
- **Sistema de Roles**: Admin, Barbero y Cliente con permisos diferenciados
- **Gestión Completa**: CRUD de barberías, barberos, clientes, servicios y citas
- **Interfaz Moderna**: Bootstrap 5.3.3 con diseño responsive
- **Seguridad**: Autenticación con password_hash, protección de rutas por rol

## 📋 Requisitos

- PHP 8.0+
- MySQL 5.7+
- XAMPP (Apache + MySQL)
- Navegador web moderno

## 🔧 Instalación

### 1. Clonar/Copiar el proyecto

```bash
# El proyecto debe estar en:
/Applications/XAMPP/xamppfiles/htdocs/lineup
```

### 2. Configurar la base de datos

**Opción A: Nueva instalación (borra datos existentes)**

```bash
# Ejecutar desde terminal:
/Applications/XAMPP/xamppfiles/bin/mysql -u root < /Applications/XAMPP/xamppfiles/htdocs/lineup/database/01_schema.sql
/Applications/XAMPP/xamppfiles/bin/mysql -u root < /Applications/XAMPP/xamppfiles/htdocs/lineup/database/02_seed.sql
```

**Opción B: Actualizar base de datos existente (conserva datos)**

```bash
# Ejecutar desde terminal:
/Applications/XAMPP/xamppfiles/bin/mysql -u root < /Applications/XAMPP/xamppfiles/htdocs/lineup/database/03_migration_updates.sql
```

### 3. Configurar archivo de configuración

Editar `app/config/config.php` si es necesario:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'lineup_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://localhost');
```

### 4. Verificar permisos

```bash
chmod -R 755 /Applications/XAMPP/xamppfiles/htdocs/lineup
```

### 5. Iniciar XAMPP

- Abrir XAMPP Control Panel
- Iniciar Apache y MySQL
- Acceder a: `http://localhost/lineup/public`

## 👥 Usuarios de Prueba

Todos los usuarios tienen la contraseña: **demo123** (texto plano, sin encriptar para desarrollo)

### Super Admin
- **Email**: admin@lineup.test
- **Password**: demo123
- **Acceso**: Panel de administración completo (CRUD de todo)

### Barberos
- **Juan**: juan@lineup.test - Password: demo123 (LineUp Centro)
- **Carlos**: carlos@lineup.test - Password: demo123 (LineUp Reforma)
- **Luis**: luis@lineup.test - Password: demo123 (LineUp Centro)

### Clientes
- **Marco**: marco@lineup.test - Password: demo123
- **Ana**: ana@lineup.test - Password: demo123
- **Pedro**: pedro@lineup.test - Password: demo123

## 🎨 Funcionalidades por Rol

### 🔴 Super Admin (SUPER_ADMIN)
- Dashboard con estadísticas globales
- CRUD completo de barberías, barberos, clientes y citas
- Reportes y estadísticas

### 🟢 Barbero (BARBER_ADMIN)
- Panel de su barbería
- Ver citas del día
- Gestionar barberos del equipo
- Gestionar servicios

### 🔵 Cliente (USER)
- Ver listado de barberías
- Ver detalle de barbería
- Agendar citas
- Ver mis citas (próximas, pasadas, canceladas)
- Cancelar citas

## 🐛 Solución de Problemas

### Error 403 Forbidden
```bash
chmod -R 755 /Applications/XAMPP/xamppfiles/htdocs/lineup
```

### Error de conexión a base de datos
- Verificar que MySQL esté corriendo en XAMPP
- Revisar credenciales en `app/config/config.php`
- Verificar que la base de datos `lineup_db` exista

### Las imágenes no se muestran
- Verificar que exista la carpeta `public/assets/img/`
- Ejecutar script de migración `03_migration_updates.sql`

---

## 📁 Estructura Completa del Proyecto (Orden de Flujo)

### 🎯 **Punto de Entrada**

#### 📄 **`index.php`** - Front Controller (Raíz del Proyecto)
**Propósito**: Único punto de entrada de toda la aplicación.
```php
// 1. Define constantes de rutas (BASE_PATH, APP_PATH, CORE_PATH)
// 2. Carga config/config.php
// 3. Autoload: App.php, Controller.php, Model.php
// 4. Autoload: todos los modelos (User, Barberia, etc.)
// 5. Autoload: helpers/functions.php
// 6. Inicia sesión: session_start()
// 7. Instancia el enrutador: new Core\App()
```

---

### ⚙️ **Núcleo del Sistema**

#### 📂 **`/core`** - Framework MVC Base

##### **`App.php`** - Enrutador Principal
**Propósito**: Analiza la URL y ejecuta el controlador/método correspondiente.
```php
// URL: /lineup/index.php/admin/barberias/5
// 1. Analiza URI: ['admin', 'barberias', '5']
// 2. Determina controlador: AdminController
// 3. Determina método: barberias()
// 4. Extrae parámetros: [5]
// 5. Ejecuta: AdminController->barberias(5)
```

##### **`Controller.php`** - Clase Base de Controladores
**Propósito**: Métodos heredados por todos los controladores.
```php
// - view($vista, $data): Carga vistas con datos
// - user(): Devuelve usuario en sesión
// - requireRole(['ADMIN']): Protege rutas por rol
// - redirect($url): Redirecciona a otra página
```

##### **`Model.php`** - Clase Base de Modelos
**Propósito**: Maneja la conexión PDO a MySQL.
```php
// - getConnection(): Singleton de PDO
// - Configuración: charset UTF-8, errores como excepciones
// - Todos los modelos heredan de esta clase
```

---

### 🔧 **Configuración**

#### 📂 **`/app/config`**

##### **`config.php`** - Configuración Global
**Propósito**: Constantes de conexión BD y URLs.
```php
// - DB_HOST, DB_NAME, DB_USER, DB_PASS: Conexión MySQL
// - BASE_URL: Ruta base del proyecto (/lineup)
```

---

### 🛠️ **Helpers Globales**

#### 📂 **`/app/helpers`**

##### **`functions.php`** - Funciones Auxiliares
**Propósito**: Utilidades usadas en toda la aplicación.
```php
// - base_url($path): Genera URLs de la app
//   Ejemplo: base_url('admin/barberias') → '/lineup/index.php/admin/barberias'
//
// - asset_url($path): Genera URLs de assets
//   Ejemplo: asset_url('assets/img/logo.png') → '/lineup/assets/img/logo.png'
//
// - e($str): Escapa HTML (prevención XSS)
//   Ejemplo: e($user['nombre']) → htmlspecialchars()
//
// - isLoggedIn(): Verifica si hay sesión activa
// - getCurrentUser(): Obtiene datos del usuario actual
// - hasRole($roles): Verifica permisos por rol
```

---

### 🎮 **Controladores** (Lógica de Negocio)

#### 📂 **`/app/controllers`**

##### **`AuthController.php`** - Autenticación
**Flujo**: Usuario accede a `/auth/login`
```php
// Métodos:
// - login(): Muestra formulario de login
// - doLogin(): Valida credenciales, crea sesión, redirige según rol
// - signup(): Muestra formulario de registro
// - doSignup(): Crea nuevo usuario tipo 'cliente'
// - logout(): Destruye sesión, redirige a home
//
// Acceso: Público (no requiere sesión)
```

##### **`HomeController.php`** - Vistas Públicas
**Flujo**: Usuario accede a `/home/index` o `/home/barberia/1`
```php
// Métodos:
// - index(): Lista todas las barberías activas con imágenes
//   → Modelo: Barberia->getAll()
//   → Vista: home/index.php
//
// - barberia($id): Detalle de una barbería específica
//   → Modelo: Barberia->getById($id)
//   → Modelo: Servicio->getByBarberia($id)
//   → Modelo: Barbero->getByBarberia($id)
//   → Vista: home/barberia.php
//
// Acceso: Público (no requiere sesión)
```

##### **`AdminController.php`** - Panel Administrador
**Flujo**: Admin accede a `/admin/panel`
**Rol requerido**: SUPER_ADMIN
```php
// Métodos:
// - panel(): Dashboard con estadísticas
// - barberias(): Lista de barberías (CRUD)
// - barberiasForm($id?): Crear/editar barbería
// - barberiasGuardar(): Procesa form (INSERT/UPDATE)
// - barberiasEliminar($id): Elimina barbería
// - barberos(): Lista todos los barberos
// - clientes(): Lista todos los clientes
// - citas(): Lista todas las citas con filtros
//
// Protección: requireRole(['SUPER_ADMIN']) en constructor
```

##### **`BarberiaController.php`** - Panel Barbería
**Flujo**: Barbero accede a `/barberia/panel`
**Rol requerido**: BARBER_ADMIN
```php
// Métodos:
// - panel(): Dashboard del dueño de barbería
//   → Citas del día
//   → Lista de barberos de su equipo
//   → Información de su barbería
//
// Protección: requireRole(['BARBER_ADMIN'])
```

##### **`ClienteController.php`** - Panel Cliente
**Flujo**: Cliente accede a `/cliente/panel`
**Rol requerido**: USER
```php
// Métodos:
// - panel(): Dashboard del cliente
//   → Próximas citas
//   → Perfil del usuario
//
// - citas(): Lista completa de citas
//   → Próximas, pasadas, canceladas
//   → Opción de cancelar cita
//
// Protección: requireRole(['USER'])
```

##### **`DashboardController.php`** - Redirección de Dashboards
**Flujo**: Usuario autenticado accede a `/dashboard`
```php
// Métodos:
// - index(): Redirige según rol del usuario
//   → SUPER_ADMIN → /admin/panel
//   → BARBER_ADMIN → /barberia/panel
//   → USER → /cliente/panel
```

---

### 📊 **Modelos** (Acceso a Datos)

#### 📂 **`/app/models`**

##### **`User.php`** - Usuarios
**Propósito**: Autenticación y gestión de usuarios.
```php
// Métodos principales:
// - login($email, $password): Valida credenciales
//   → Acepta texto plano o bcrypt
//   → Devuelve: id, nombre, email, role_key
//
// - create($data): Crea nuevo usuario
// - getAll(), getById($id): Consultas básicas
//
// Tabla: usuarios
// Campos: id_usuario, nombre, apellido, email, password_hash, tipo_usuario
```

##### **`Barberia.php`** - Barberías
**Propósito**: CRUD de barberías.
```php
// Métodos principales:
// - getAll(): Lista todas las barberías activas
//   → SELECT: id, nombre, direccion, ciudad, telefono, imagen, horarios
//
// - getById($id): Detalle completo de barbería
//   → Usado en home/barberia.php
//
// - getWithServices($id): Barbería con servicios
// - create($data), update($id, $data), delete($id)
//
// Tabla: barberias
// Campos clave: id_barberia, nombre, imagen (nombre del archivo), descripcion
```

##### **`Barbero.php`** - Barberos
**Propósito**: Gestión de barberos y su relación con barberías.
```php
// Métodos principales:
// - getByBarberia($id_barberia): Lista barberos de una barbería
//   → JOIN con usuarios para obtener nombre completo
//
// - getAll(), getById($id)
// - create($data), update($id, $data)
//
// Tabla: barberos
// Campos: id_barbero, id_usuario, id_barberia, especialidades
```

##### **`Cliente.php`** - Clientes
**Propósito**: Información de clientes.
```php
// Métodos principales:
// - getByUsuario($id_usuario): Datos del cliente
// - getAll(): Lista todos los clientes
// - getTotalVisitas($id_cliente): Historial
//
// Tabla: clientes
// Campos: id_cliente, id_usuario, tipo_cabello, total_visitas
```

##### **`Servicio.php`** - Servicios
**Propósito**: Servicios ofrecidos por barberías.
```php
// Métodos principales:
// - getByBarberia($id_barberia): Servicios disponibles
//   → JOIN con servicios_barberia para precios específicos
//
// - getAll(), create($data), update($id, $data)
//
// Tablas: servicios, servicios_barberia
// Campos: id_servicio, nombre, descripcion, duracion_minutos, precio_base
```

##### **`Cita.php`** - Citas/Reservaciones
**Propósito**: Gestión de citas.
```php
// Métodos principales:
// - getByCliente($id_cliente): Citas del cliente
// - getByBarbero($id_barbero): Citas del barbero
// - getByBarberia($id_barberia): Citas de la barbería
// - getByFecha($fecha): Citas del día
// - create($data): Agendar nueva cita
// - cancelar($id): Cambiar estatus a 'cancelada'
//
// Tabla: citas
// Campos: id_cita, fecha_cita, hora_inicio, hora_fin, estatus
```

---

### 🎨 **Vistas** (Interfaz de Usuario)

#### 📂 **`/app/views`**

##### 📁 **`/layouts`**

###### **`main.php`** - Layout Maestro
**Propósito**: Template principal usado por todas las vistas.
```php
// Estructura:
// 1. <!DOCTYPE html>, <head> (Bootstrap 5.3.3 CDN, styles.css)
// 2. <body>
// 3. Navbar dinámica según rol:
//    - Sin sesión: Inicio | Login | Registro
//    - SUPER_ADMIN: Panel Admin | Barberías | Citas
//    - BARBER_ADMIN: Mi Barbería | Citas
//    - USER: Inicio | Mis Citas | Perfil
// 4. <?php require $viewPath; ?> (Vista específica)
// 5. Footer
// 6. Bootstrap JS
```

##### 📁 **`/auth`** - Autenticación

###### **`login.php`** - Inicio de Sesión
**Ruta**: `/auth/login`
```php
// Formulario con:
// - Email
// - Password
// - Botón "Iniciar sesión"
// - Link a registro
// - Muestra credenciales de prueba (admin, barbero, cliente)
```

###### **`signup.php`** - Registro
**Ruta**: `/auth/signup`
```php
// Formulario con:
// - Nombre, Apellido
// - Email, Password, Confirmar Password
// - Teléfono
// - Botón "Registrarse"
// - Crea usuario tipo 'cliente'
```

##### 📁 **`/home`** - Vistas Públicas

###### **`index.php`** - Página Principal
**Ruta**: `/home/index`
**Datos**: Array de barberías desde BD
```php
// Muestra:
// - Header con buscador (estático)
// - Sidebar con filtros (estático)
// - Grid de tarjetas de barberías:
//   · Imagen: asset_url('assets/img/' . $barberia['imagen'])
//   · Nombre, dirección, horarios
//   · Botones: Ver teléfono, Detalles
//
// Datos dinámicos: foreach ($barberias as $barberia)
```

###### **`barberia.php`** - Detalle de Barbería
**Ruta**: `/home/barberia/1`
**Datos**: $barberia, $servicios, $barberos
```php
// Muestra:
// - Imagen destacada de la barbería
// - Nombre, descripción, dirección, teléfono, horarios
// - Lista de servicios con precios
// - Lista de barberos con especialidades
// - Botón "Agendar Cita" (solo si está logueado como cliente)
```

##### 📁 **`/admin`** - Panel Administrador

###### **`panel.php`** - Dashboard Admin
**Ruta**: `/admin/panel`
**Rol**: SUPER_ADMIN
```php
// Muestra estadísticas:
// - Total de barberías
// - Total de barberos
// - Total de clientes
// - Citas del día
```

###### **`barberias.php`** - Lista de Barberías
**Ruta**: `/admin/barberias`
**Rol**: SUPER_ADMIN
```php
// Tabla con:
// - Nombre, Ciudad, Teléfono, Estado
// - Acciones: Editar | Eliminar
// - Botón "Nueva Barbería"
```

###### **`barberias_form.php`** - Formulario Barbería
**Ruta**: `/admin/barberias/form` o `/admin/barberias/form/5`
**Rol**: SUPER_ADMIN
```php
// Formulario con:
// - Nombre, Teléfono, Email
// - Dirección, Ciudad, Estado, CP
// - Descripción, Horarios
// - Botón "Guardar"
// - Modo: Crear (sin ID) o Editar (con ID)
```

###### **`barberos.php`** - Lista de Barberos
**Ruta**: `/admin/barberos`
**Rol**: SUPER_ADMIN
```php
// Tabla con:
// - Nombre completo
// - Barbería asignada
// - Especialidades
// - Años de experiencia
```

###### **`clientes.php`** - Lista de Clientes
**Ruta**: `/admin/clientes`
**Rol**: SUPER_ADMIN
```php
// Tabla con:
// - Nombre, Email, Teléfono
// - Total de visitas
// - Estado (activo/inactivo)
```

###### **`citas.php`** - Lista de Citas
**Ruta**: `/admin/citas`
**Rol**: SUPER_ADMIN
```php
// Tabla con filtros:
// - Cliente, Barbero, Barbería
// - Fecha, Hora, Servicio
// - Estado (confirmada/completada/cancelada)
// - Precio
```

##### 📁 **`/barberia`** - Panel Barbería

###### **`panel.php`** - Dashboard Barbería
**Ruta**: `/barberia/panel`
**Rol**: BARBER_ADMIN
```php
// Muestra:
// - Citas del día de la barbería
// - Lista de barberos del equipo
// - Información de la barbería
```

##### 📁 **`/cliente`** - Panel Cliente

###### **`panel.php`** - Dashboard Cliente
**Ruta**: `/cliente/panel`
**Rol**: USER
```php
// Muestra:
// - Próximas citas
// - Perfil del usuario
// - Estadísticas: total de visitas
```

###### **`citas.php`** - Mis Citas
**Ruta**: `/cliente/citas`
**Rol**: USER
```php
// Muestra:
// - Tabs: Próximas | Pasadas | Canceladas
// - Lista de citas con:
//   · Barbería, Servicio
//   · Fecha, Hora
//   · Botón "Cancelar" (solo próximas)
```

---

### 🗄️ **Base de Datos**

#### 📂 **`/database`**

##### **`01_schema.sql`** - Estructura de Tablas
**Propósito**: Crea la base de datos completa desde cero.
```sql
-- Crea 11 tablas:
-- 1. usuarios (admin, barbero, cliente)
-- 2. barberias (nombre, dirección, imagen, horarios)
-- 3. barberos (relación usuario-barbería)
-- 4. clientes (relación usuario, historial)
-- 5. servicios (corte, barba, tinte, etc.)
-- 6. servicios_barberia (precios específicos por barbería)
-- 7. citas (reservaciones con fecha/hora)
-- 8. pagos (registro de transacciones)
-- 9. calificaciones (reviews de clientes)
-- 10. horarios_especiales (excepciones de horario)
-- 11. dias_no_laborables (días festivos, vacaciones)
```

##### **`02_seed.sql`** - Datos de Prueba
**Propósito**: Inserta datos de ejemplo para desarrollo.
```sql
-- Inserta:
-- - 1 admin, 3 barberos, 3 clientes
-- - 3 barberías (Centro, Reforma, Plaza)
-- - 8 servicios (corte, fade, barba, etc.)
-- - Relación servicios-barberías con precios
-- - 6 citas de ejemplo (confirmadas y completadas)
-- - Contraseñas: demo123 (texto plano)
```

##### **`03_migration_updates.sql`** - Migraciones
**Propósito**: Actualiza BD existente sin borrar datos.
```sql
-- Agrega campos nuevos:
-- - barberias.imagen (VARCHAR 255)
-- - barberias.descripcion (TEXT)
-- - clientes.estado_cliente (ENUM)
-- - UPDATE: asigna imágenes a las 3 barberías
```

##### **`04_update_passwords.sql`** - Actualizar Contraseñas
**Propósito**: Convierte contraseñas a texto plano para desarrollo.
```sql
-- UPDATE usuarios SET password_hash = 'demo123'
```

---

### 🎨 **Assets Estáticos**

#### 📂 **`/assets`**

##### 📁 **`/assets/css`**

###### **`styles.css`** - Estilos Personalizados
**Propósito**: Complementa Bootstrap con estilos custom.
```css
/* Clases principales:
 * - .tarjeta-negocio: Cards de barberías
 * - .heroe-busqueda: Header de búsqueda
 * - .panel-filtros: Sidebar de filtros
 * - .etiqueta: Tags de servicios
 * - .tarjeta-fondo: Cards con fondo
 */
```

##### 📁 **`/assets/img`**

**Imágenes de Barberías** (referenciadas en BD)
```
barberia-centro.png      → LineUp Centro (id_barberia = 1)
barberia-tab2000.png     → LineUp Reforma (id_barberia = 2)
barberia-casablanca.png  → LineUp Plaza (id_barberia = 3)
barberia-hero.avif       → Imagen hero (no en BD)
```

⚠️ **CRÍTICO**: 
- La BD guarda **solo el nombre** del archivo (ej: `barberia-centro.png`)
- El helper `asset_url()` construye la ruta completa: `/lineup/assets/img/barberia-centro.png`
- Si borras una imagen física pero está en BD → Error 404 en navegador

---

### 🧪 **Archivos de Desarrollo/Debug**

#### 📄 **`debug_urls.php`**
**Propósito**: Testing de helpers base_url() y asset_url()
```php
// Ejecutar: http://localhost/lineup/debug_urls.php
// Muestra: URLs generadas para verificar rutas
```

#### 📄 **`test-images.html`**
**Propósito**: Testing de carga de imágenes
```html
<!-- Verifica que las imágenes de barberías se carguen correctamente -->
```

#### 📄 **`README.md`**
**Propósito**: Documentación completa del proyecto (este archivo).

---

## 🔄 Flujo Completo de una Request (Ejemplo Detallado)

### 📍 Ejemplo: Usuario accede a `http://localhost/lineup/index.php/home/barberia/1`

#### **1️⃣ Front Controller** → `index.php`
```php
// Archivo: /lineup/index.php (raíz del proyecto)

// Define constantes de rutas
define('BASE_PATH', __DIR__);                    // /Applications/XAMPP/.../lineup
define('APP_PATH', BASE_PATH . '/app');          // /Applications/XAMPP/.../lineup/app
define('CORE_PATH', BASE_PATH . '/core');        // /Applications/XAMPP/.../lineup/core

// Carga configuración
require_once APP_PATH . '/config/config.php';    // DB_HOST, DB_NAME, BASE_URL

// Autoload clases del núcleo
require_once CORE_PATH . '/App.php';             // Enrutador
require_once CORE_PATH . '/Controller.php';      // Clase base controladores
require_once CORE_PATH . '/Model.php';           // Clase base modelos

// Autoload helpers
require_once APP_PATH . '/helpers/functions.php'; // base_url(), asset_url(), e()

// Autoload todos los modelos
require_once APP_PATH . '/models/User.php';
require_once APP_PATH . '/models/Barberia.php';
require_once APP_PATH . '/models/Barbero.php';
require_once APP_PATH . '/models/Cliente.php';
require_once APP_PATH . '/models/Servicio.php';
require_once APP_PATH . '/models/Cita.php';

// Inicia sesión PHP
session_start();                                  // $_SESSION disponible

// Instancia el enrutador y ejecuta
$app = new Core\App();                           // ← Aquí empieza el enrutamiento
```

---

#### **2️⃣ Enrutador** → `core/App.php`
```php
// Archivo: /lineup/core/App.php

class App {
    public function __construct() {
        // Obtiene la URI: /lineup/index.php/home/barberia/1
        $url = $_GET['url'] ?? 'home/index';     // Si no hay URL → 'home/index'
        
        // Divide la URL en partes
        $url = explode('/', trim($url, '/'));
        // Resultado: ['home', 'barberia', '1']
        
        // 1. Extrae el controlador (primer segmento)
        $controllerName = ucfirst($url[0]) . 'Controller';  // 'HomeController'
        $controllerFile = APP_PATH . '/controllers/' . $controllerName . '.php';
        
        // 2. Verifica que exista el archivo
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controller = new $controllerName();  // Instancia HomeController
        } else {
            die("Controlador no encontrado: $controllerName");
        }
        
        // 3. Extrae el método (segundo segmento)
        $method = $url[1] ?? 'index';            // 'barberia'
        
        // 4. Verifica que el método exista
        if (method_exists($controller, $method)) {
            // 5. Extrae parámetros (resto de segmentos)
            $params = array_slice($url, 2);      // [1]
            
            // 6. Ejecuta: HomeController->barberia(1)
            call_user_func_array([$controller, $method], $params);
        } else {
            die("Método no encontrado: $method");
        }
    }
}
```

---

#### **3️⃣ Controlador** → `app/controllers/HomeController.php`
```php
// Archivo: /lineup/app/controllers/HomeController.php

class HomeController extends Core\Controller {
    
    public function barberia($id) {
        // 1. Instancia los modelos necesarios
        $barberiaModel = new App\Models\Barberia();
        $servicioModel = new App\Models\Servicio();
        $barberoModel = new App\Models\Barbero();
        
        // 2. Obtiene datos de la base de datos
        $barberia = $barberiaModel->getById($id);     // SELECT * FROM barberias WHERE id = 1
        $servicios = $servicioModel->getByBarberia($id); // SELECT servicios de barbería 1
        $barberos = $barberoModel->getByBarberia($id);   // SELECT barberos de barbería 1
        
        // 3. Verifica que la barbería existe
        if (!$barberia) {
            header('Location: ' . base_url('home/index'));
            exit;
        }
        
        // 4. Prepara datos para la vista
        $data = [
            'barberia' => $barberia,   // Array con datos de la barbería
            'servicios' => $servicios, // Array de servicios
            'barberos' => $barberos    // Array de barberos
        ];
        
        // 5. Carga la vista
        $this->view('home/barberia', $data);
        // → Ejecuta Controller->view() heredado de core/Controller.php
    }
}
```

---

#### **4️⃣ Modelo** → `app/models/Barberia.php`
```php
// Archivo: /lineup/app/models/Barberia.php

class Barberia extends Core\Model {
    
    public function getById($id) {
        // Obtiene conexión PDO (heredada de Model.php)
        $db = $this->getConnection();
        
        // Query preparado (prevención SQL Injection)
        $sql = "SELECT 
                    id_barberia, nombre, telefono, email, 
                    direccion, ciudad, estado, codigo_postal,
                    imagen, descripcion, horario_apertura, horario_cierre,
                    dias_laborales
                FROM barberias 
                WHERE id_barberia = :id 
                AND estado_barberia = 'activa'";
        
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        // Devuelve array asociativo
        return $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Resultado ejemplo:
        // [
        //   'id_barberia' => 1,
        //   'nombre' => 'LineUp Centro',
        //   'telefono' => '+52 993 123 4567',
        //   'imagen' => 'barberia-centro.png',  ← Solo el nombre del archivo
        //   'descripcion' => 'Barbería en el corazón...',
        //   ...
        // ]
    }
}
```

---

#### **5️⃣ Clase Base Controller** → `core/Controller.php`
```php
// Archivo: /lineup/core/Controller.php

class Controller {
    
    protected function view(string $view, array $data = []) {
        // 1. Extrae variables del array $data
        extract($data);
        // Convierte: ['barberia' => [...]] en variable $barberia
        
        // 2. Construye ruta del archivo de vista
        $viewPath = APP_PATH . '/views/' . $view . '.php';
        // Resultado: /lineup/app/views/home/barberia.php
        
        // 3. Verifica que existe
        if (!file_exists($viewPath)) {
            die("Vista no encontrada: $view");
        }
        
        // 4. Carga el layout maestro (que incluye la vista)
        require_once APP_PATH . '/views/layouts/main.php';
        // → El layout usa $viewPath para incluir la vista específica
    }
}
```

---

#### **6️⃣ Layout Maestro** → `app/views/layouts/main.php`
```php
// Archivo: /lineup/app/views/layouts/main.php

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LineUp - Sistema de Barberías</title>
    
    <!-- Bootstrap 5.3.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="<?= asset_url('assets/css/styles.css') ?>">
    <!-- Resultado: /lineup/assets/css/styles.css -->
</head>
<body>
    <!-- Navbar dinámica según rol del usuario -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('home/index') ?>">LineUp</a>
            
            <?php if (isLoggedIn()): ?>
                <!-- Menú para usuarios autenticados -->
                <ul class="navbar-nav">
                    <?php if (hasRole('SUPER_ADMIN')): ?>
                        <li><a href="<?= base_url('admin/panel') ?>">Panel Admin</a></li>
                    <?php elseif (hasRole('BARBER_ADMIN')): ?>
                        <li><a href="<?= base_url('barberia/panel') ?>">Mi Barbería</a></li>
                    <?php else: ?>
                        <li><a href="<?= base_url('cliente/panel') ?>">Mis Citas</a></li>
                    <?php endif; ?>
                    <li><a href="<?= base_url('auth/logout') ?>">Cerrar Sesión</a></li>
                </ul>
            <?php else: ?>
                <!-- Menú para visitantes -->
                <ul class="navbar-nav">
                    <li><a href="<?= base_url('auth/login') ?>">Iniciar Sesión</a></li>
                    <li><a href="<?= base_url('auth/signup') ?>">Registrarse</a></li>
                </ul>
            <?php endif; ?>
        </div>
    </nav>
    
    <!-- Contenido principal (vista específica) -->
    <main>
        <?php require $viewPath; ?>
        <!-- Incluye: /lineup/app/views/home/barberia.php -->
    </main>
    
    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <p>&copy; 2025 LineUp. Todos los derechos reservados.</p>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```

---

#### **7️⃣ Vista Específica** → `app/views/home/barberia.php`
```php
// Archivo: /lineup/app/views/home/barberia.php

<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="tarjeta-fondo p-4 mb-4">
          <!-- Imagen de la barbería -->
          <?php if (!empty($barberia['imagen'])): ?>
            <img src="<?= asset_url('assets/img/' . e($barberia['imagen'])) ?>" 
                 alt="<?= e($barberia['nombre']) ?>" 
                 class="img-fluid rounded mb-3">
            <!-- Helper asset_url() construye: /lineup/assets/img/barberia-centro.png -->
            <!-- Helper e() escapa HTML: htmlspecialchars() -->
          <?php endif; ?>
          
          <!-- Información de la barbería -->
          <h1 class="h3 mb-3"><?= e($barberia['nombre']) ?></h1>
          <!-- Variables extraídas: $barberia, $servicios, $barberos -->
          
          <?php if (!empty($barberia['descripcion'])): ?>
            <p class="text-muted mb-3"><?= e($barberia['descripcion']) ?></p>
          <?php endif; ?>
          
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <p class="mb-2">
                <i class="bi bi-geo-alt me-2"></i>
                <?= e($barberia['direccion'] ?? 'Sin dirección') ?>
              </p>
              <p class="mb-2">
                <i class="bi bi-telephone me-2"></i>
                <?= e($barberia['telefono'] ?? 'Sin teléfono') ?>
              </p>
            </div>
            <div class="col-md-6">
              <p class="mb-2">
                <i class="bi bi-clock me-2"></i>
                <?= date('g:i A', strtotime($barberia['horario_apertura'])) ?> - 
                <?= date('g:i A', strtotime($barberia['horario_cierre'])) ?>
              </p>
            </div>
          </div>
        </div>
        
        <!-- Sección de servicios -->
        <div class="tarjeta-fondo p-4 mb-4">
          <h5 class="mb-3"><i class="bi bi-scissors me-2"></i>Servicios Disponibles</h5>
          <?php if (!empty($servicios)): ?>
            <div class="row g-3">
              <?php foreach ($servicios as $servicio): ?>
                <div class="col-md-6">
                  <div class="border rounded p-3">
                    <div class="d-flex justify-content-between align-items-start">
                      <div>
                        <h6 class="mb-1"><?= e($servicio['nombre']) ?></h6>
                        <small class="text-muted"><?= e($servicio['duracion'] ?? '30') ?> min</small>
                      </div>
                      <span class="badge bg-primary">
                        $<?= number_format($servicio['precio'] ?? 0, 2) ?>
                      </span>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="alert alert-info">No hay servicios disponibles</div>
          <?php endif; ?>
        </div>
        
        <!-- Sección de barberos -->
        <div class="tarjeta-fondo p-4">
          <h5 class="mb-3"><i class="bi bi-people me-2"></i>Nuestros Barberos</h5>
          <?php if (!empty($barberos)): ?>
            <div class="row g-3">
              <?php foreach ($barberos as $barbero): ?>
                <div class="col-md-6">
                  <div class="d-flex align-items-center border rounded p-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width:60px;height:60px">
                      <i class="bi bi-person fs-3"></i>
                    </div>
                    <div>
                      <h6 class="mb-0"><?= e($barbero['nombre']) ?> <?= e($barbero['apellido']) ?></h6>
                      <?php if (!empty($barbero['especialidades'])): ?>
                        <small class="text-muted"><?= e($barbero['especialidades']) ?></small>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="alert alert-warning">No hay barberos disponibles</div>
          <?php endif; ?>
        </div>
      </div>
      
      <!-- Sidebar de agendamiento -->
      <div class="col-lg-4">
        <div class="tarjeta-fondo p-4 position-sticky" style="top: 20px;">
          <h5 class="mb-3">Agendar Cita</h5>
          <?php if (isLoggedIn() && hasRole('USER')): ?>
            <a href="<?= base_url('cliente/agendar/' . $barberia['id_barberia']) ?>" 
               class="btn btn-primary w-100">
              <i class="bi bi-calendar-plus me-2"></i>Reservar Ahora
            </a>
          <?php else: ?>
            <div class="alert alert-info">
              <a href="<?= base_url('auth/login') ?>" class="alert-link">Inicia sesión</a> o 
              <a href="<?= base_url('auth/signup') ?>" class="alert-link">regístrate</a> 
              para agendar una cita
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
```

---

#### **8️⃣ Respuesta HTML al Navegador**
```html
<!-- El navegador recibe HTML completo renderizado -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LineUp - Sistema de Barberías</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/lineup/assets/css/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <!-- Navbar dinámico según sesión -->
    </nav>
    
    <main>
        <div class="py-4">
          <div class="container">
            <!-- Imagen de la barbería -->
            <img src="/lineup/assets/img/barberia-centro.png" alt="LineUp Centro">
            
            <!-- Nombre y descripción -->
            <h1 class="h3 mb-3">LineUp Centro</h1>
            <p class="text-muted">Barbería en el corazón de Villahermosa...</p>
            
            <!-- Servicios -->
            <h5>Servicios Disponibles</h5>
            <div>Corte clásico - $120.00</div>
            <div>Fade - $150.00</div>
            
            <!-- Barberos -->
            <h5>Nuestros Barberos</h5>
            <div>Juan Pérez - Fade, Corte clásico</div>
          </div>
        </div>
    </main>
    
    <footer class="bg-dark text-white text-center py-3">
        <p>&copy; 2025 LineUp. Todos los derechos reservados.</p>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```

---

#### **9️⃣ Carga de Assets**
```
Navegador solicita:
1. GET /lineup/assets/css/styles.css
   ← Servidor: /Applications/XAMPP/.../lineup/assets/css/styles.css

2. GET /lineup/assets/img/barberia-centro.png
   ← Servidor: /Applications/XAMPP/.../lineup/assets/img/barberia-centro.png

3. GET https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css
   ← CDN externo

4. GET https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js
   ← CDN externo
```

---

### 📊 Resumen del Flujo

```
Usuario escribe URL
       ↓
1. index.php (Front Controller)
   → Carga configuración, modelos, helpers
   → Inicia sesión
   → Instancia Core\App
       ↓
2. core/App.php (Enrutador)
   → Analiza URL: ['home', 'barberia', '1']
   → Carga HomeController
   → Ejecuta método barberia(1)
       ↓
3. HomeController->barberia(1)
   → Instancia modelos (Barberia, Servicio, Barbero)
   → Consulta BD: getById(1), getByBarberia(1)
   → Llama view('home/barberia', $data)
       ↓
4. app/models/Barberia.php
   → SELECT * FROM barberias WHERE id = 1
   → Devuelve array: ['nombre' => 'LineUp Centro', 'imagen' => 'barberia-centro.png', ...]
       ↓
5. core/Controller->view()
   → extract($data): crea variables $barberia, $servicios, $barberos
   → Carga layouts/main.php
       ↓
6. layouts/main.php
   → Genera estructura HTML (header, navbar, footer)
   → Incluye vista específica: home/barberia.php
       ↓
7. home/barberia.php
   → Genera HTML con datos de BD
   → Usa helpers: asset_url(), e()
   → Construye URLs: /lineup/assets/img/barberia-centro.png
       ↓
8. HTML completo enviado al navegador
   → Navegador renderiza página
   → Solicita assets (CSS, imágenes, JS)
       ↓
9. Usuario ve la página completa
```

---

## 🔐 Sistema de Seguridad

- **Autenticación**: Acepta contraseñas en texto plano (desarrollo) o bcrypt (producción)
- **Sesiones PHP**: Datos del usuario en `$_SESSION['user']`
- **Protección de rutas**: Método `requireRole()` en constructores de controladores
- **SQL Injection**: Todas las consultas usan `PDO::prepare()` con placeholders
- **XSS**: Función `e()` escapa HTML en todas las vistas

⚠️ **NOTA**: Las contraseñas están en texto plano para facilitar desarrollo. Para producción, descomentar `password_hash()` en `AuthController.php` línea 118.

---

## 🎯 Patrón MVC Aplicado

```
Usuario → URL → Front Controller (index.php)
                     ↓
                  Enrutador (App.php)
                     ↓
              Controlador (HomeController)
                     ↓
            ┌────────┴────────┐
            ↓                 ↓
         Modelo            Vista
       (Barberia.php)   (home/index.php)
            ↓                 ↓
        Base Datos         HTML/CSS
                     ↓
                 Navegador
```

---

**Última actualización**: 6 de noviembre de 2025

---

## 📚 Documentación Adicional

### 🎨 Manejo de Imágenes

**Flujo de imágenes desde BD hasta el navegador:**

```
Base de Datos
└─ barberias.imagen = 'barberia-centro.png'  (solo nombre del archivo)
       ↓
Modelo (Barberia.php)
└─ getById(1) → ['imagen' => 'barberia-centro.png']
       ↓
Controlador (HomeController)
└─ $barberia = $barberiaModel->getById(1)
       ↓
Vista (home/barberia.php)
└─ asset_url('assets/img/' . $barberia['imagen'])
       ↓
Helper (functions.php)
└─ '/lineup/assets/img/barberia-centro.png'
       ↓
HTML generado
└─ <img src="/lineup/assets/img/barberia-centro.png">
       ↓
Navegador
└─ GET /lineup/assets/img/barberia-centro.png
       ↓
Servidor Apache
└─ /Applications/XAMPP/.../lineup/assets/img/barberia-centro.png
```

**⚠️ Reglas importantes:**
1. La BD **solo guarda el nombre** del archivo (ej: `barberia-centro.png`)
2. La **ruta completa** se construye en tiempo de ejecución con `asset_url()`
3. Los archivos físicos **deben existir** en `/lineup/assets/img/`
4. Si borras una imagen física pero la BD la referencia → **Error 404**

---

### 🔐 Sistema de Roles y Permisos

**Roles disponibles:**
- `SUPER_ADMIN`: Acceso completo al sistema
- `BARBER_ADMIN`: Gestión de su barbería
- `USER`: Cliente con acceso a citas

**Protección de rutas:**
```php
// En el constructor del controlador:
class AdminController extends Core\Controller {
    public function __construct() {
        $this->requireRole(['SUPER_ADMIN']);  // Solo admins
    }
}

// En métodos específicos:
if (!hasRole('USER')) {
    header('Location: ' . base_url('auth/login'));
    exit;
}
```

---

### 🛡️ Seguridad Implementada

1. **SQL Injection**: Todas las queries usan `PDO::prepare()` con placeholders
   ```php
   $stmt = $db->prepare("SELECT * FROM barberias WHERE id = :id");
   $stmt->execute(['id' => $id]);
   ```

2. **XSS (Cross-Site Scripting)**: Función `e()` escapa HTML en todas las vistas
   ```php
   <h1><?= e($barberia['nombre']) ?></h1>  // htmlspecialchars()
   ```

3. **CSRF**: Validación de sesión en acciones críticas
   ```php
   if (!isLoggedIn()) {
       header('Location: ' . base_url('auth/login'));
       exit;
   }
   ```

4. **Contraseñas**: Sistema flexible (texto plano para dev, bcrypt para producción)
   ```php
   // Para producción, descomentar en AuthController.php:
   // $passwordHash = password_hash($password, PASSWORD_DEFAULT);
   ```

---

### 📝 Convenciones de Código

**Nombres de archivos:**
- Controladores: `NombreController.php` (PascalCase)
- Modelos: `Nombre.php` (PascalCase)
- Vistas: `nombre.php` (lowercase)
- Helpers: `functions.php` (lowercase)

**Nombres de clases:**
- Controladores: `class NombreController extends Core\Controller`
- Modelos: `class Nombre extends Core\Model`

**Nombres de métodos:**
- Controladores: `public function nombreMetodo()` (camelCase)
- Modelos: `public function getNombre()` (camelCase)

**Nombres de variables:**
- PHP: `$nombreVariable` (camelCase)
- BD: `nombre_columna` (snake_case)

---

### 🚀 Próximas Mejoras Sugeridas

1. **Sistema de Upload de Imágenes**: Permitir a barberos subir/editar fotos
2. **Validación de formularios**: JS en frontend + PHP en backend
3. **Paginación**: Para listados largos (barberías, citas)
4. **Búsqueda y filtros**: Por ciudad, servicios, precios
5. **Sistema de calificaciones**: Ya existe tabla, falta implementar UI
6. **Notificaciones**: Email/SMS para confirmación de citas
7. **API REST**: Para futuras apps móviles
8. **Panel de reportes**: Estadísticas avanzadas para admin

---

### 🐛 Debugging

**Habilitar errores de PHP:**
```php
// Ya está en index.php:
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

**Ver queries SQL:**
```php
// En cualquier modelo:
echo $sql;
var_dump($params);
die();
```

**Inspeccionar sesión:**
```php
// En cualquier vista:
<pre><?php var_dump($_SESSION); ?></pre>
```

**Testing de helpers:**
```bash
# Acceder a:
http://localhost/lineup/debug_urls.php
```

---

### 📦 Dependencias Externas

**Frontend:**
- Bootstrap 5.3.3 (CDN)
- Bootstrap Icons (CDN)

**Backend:**
- PHP 8.0+
- MySQL 5.7+
- PDO (PHP Data Objects)

**No se requiere:**
- Composer
- Node.js / npm
- Frameworks adicionales
