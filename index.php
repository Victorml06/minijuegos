<?php
session_start();
if (!isset($_GET['c'])) {
    $_GET['c'] = 'Login';
}
if (!isset($_GET['m'])) {
    $_GET['m'] = 'mostrarFormulario';
}

$nombreControlador = 'c' . $_GET['c'];

$metodo = $_GET['m'];
require_once __DIR__ . '/controladores/' . $nombreControlador . '.php';
$controlador = new $nombreControlador();

$datos = [];
if (method_exists($controlador, $metodo)) {
    $datos = $controlador->$metodo();
}

$vista = __DIR__ . '/vistas/' . $controlador->vista;
include($vista);
?>