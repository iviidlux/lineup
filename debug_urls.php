<?php
// Script de debug para verificar rutas
require_once 'app/config/config.php';
require_once 'app/helpers/functions.php';

echo "BASE_URL: " . BASE_URL . "\n";
echo "base_url(): " . base_url() . "\n";
echo "asset_url('assets/img/barberia-centro.png'): " . asset_url('assets/img/barberia-centro.png') . "\n";
echo "\nRuta completa esperada: http://localhost/lineup/assets/img/barberia-centro.png\n";
?>
