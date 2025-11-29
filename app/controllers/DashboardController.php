<?php
namespace App\Controllers;
use Core\Controller;

class DashboardController extends Controller {

    public function user() {
        // Redirigir al nuevo controlador ClienteController
        header('Location: ' . base_url('cliente/panel'));
        exit;
    }

    public function barber() {
        // Redirigir al nuevo controlador BarberiaController
        header('Location: ' . base_url('barberia/panel'));
        exit;
    }

    public function super() {
        // Redirigir al nuevo controlador AdminController
        header('Location: ' . base_url('admin/panel'));
        exit;
    }
}
