<?php
require_once __DIR__ . '/../modelos/mUsuario.php';

class cLogin
{
    public $vista;
    public $modelo;

    public function __construct()
    {
        $this->modelo = new mUsuario();
    }

    public function mostrarFormulario()
    {
        $this->vista = 'login.php';
        return;
    }



    public function login()
    {
        if (!isset($_POST['correo']) || !isset($_POST['contrasenia'])) {
            $this->vista = 'error.php';
            return "Faltan datos";
        }

        $correo = $_POST['correo'];
        $contrasena = $_POST['contrasenia'];

        $fila = $this->modelo->obtenerPorCredenciales($correo, $contrasena);

        if ($fila) {
            $_SESSION['usuario'] = $fila['usuario'];
            $_SESSION['id'] = $fila['id']; // Guardamos también el ID por si acaso
            header("Location: index.php?c=Juegos&m=listar");
            exit();
        } else {
            $this->vista = 'error.php';
            return "Datos incorrectos";
        }
    }

    public function salir()
    {
        session_destroy();
        header("Location: index.php?c=Login&m=mostrarFormulario");
        exit();
    }
}
?>