<?php
require_once __DIR__ . '/mConectar.php';

class mUsuario extends mConectar
{
    public function obtenerPorCredenciales($correo, $contrasena)
    {
        $sql = 'SELECT * FROM usuarios WHERE correo="' . $correo . '" AND contrasenia="' . $contrasena . '"';
        try {
            $resultado = $this->conexion->query($sql);
            return $resultado->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw $e;
        }
    }
}
?>