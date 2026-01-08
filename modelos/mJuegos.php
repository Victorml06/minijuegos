<?php
require_once __DIR__ . '/mConectar.php';

class mJuegos extends mConectar
{
    public function listar()
    {
        $sql = "SELECT id, nombre FROM juegos";
        try {
            $stmt = $this->conexion->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function obtener($id)
    {
        $sql = "SELECT * FROM juegos WHERE id = " . $id;
        try {
            $stmt = $this->conexion->query($sql);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }
}
?>