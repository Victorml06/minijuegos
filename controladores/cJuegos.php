<?php
require_once __DIR__ . '/../modelos/mJuegos.php';

class cJuegos
{
    public $vista;
    public $modelo;

    public function __construct()
    {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?c=Login&m=mostrarFormulario");
            exit();
        }
        $this->modelo = new mJuegos();
    }

    public function listar()
    {
        $juegos = $this->modelo->listar();

        $recientes = [];
        if (isset($_COOKIE['ultimos_juegos'])) {
            $recientes = json_decode($_COOKIE['ultimos_juegos'], true);
        }

        $datos = [
            'todos' => $juegos,
            'recientes' => $recientes
        ];

        $this->vista = 'lista_juegos.php';
        return $datos;
    }

    public function ver()
    {
        if (isset($_GET['id'])) {
            $juego = $this->modelo->obtener($_GET['id']);

            if ($juego) {
                // Lógica de Cookies
                $recientes = [];
                if (isset($_COOKIE['ultimos_juegos'])) {
                    $recientes = json_decode($_COOKIE['ultimos_juegos'], true);
                }

                // Eliminar si ya existe para ponerlo el primero (o último en la pila)
                foreach ($recientes as $key => $r) {
                    if ($r['id'] == $juego['id']) {
                        unset($recientes[$key]);
                    }
                }

                // Añadir al principio
                array_unshift($recientes, [
                    'id' => $juego['id'],
                    'nombre' => $juego['nombre']
                ]);

                // Mantener solo 3
                $recientes = array_slice($recientes, 0, 3);

                setcookie('ultimos_juegos', json_encode($recientes), time() + (86400 * 30), "/"); // 30 días
            }

            $this->vista = 'detalle_juego.php';
            return $juego;
        } else {
            header("Location: index.php?c=Juegos&m=listar");
            exit();
        }
    }
}
?>