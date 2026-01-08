<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Juegos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <div class="barra-usuario">
        <span>Usuario: <?php echo htmlspecialchars($_SESSION['usuario'] ?? 'Invitado'); ?></span>
        <a href="index.php?c=Login&m=salir" class="boton-salir">[ Cerrar Sesión ]</a>
    </div>

    <div class="contenedor ancho">
        <h1>Lista de Juegos</h1>

        <?php
        if (!empty($datos['recientes'])) {
            echo "<h3>Visitados Recientemente</h3>";
            echo '<div class="grupo-botones" style="margin-bottom: 30px; border-bottom: 1px solid #333; padding-bottom: 20px;">';
            foreach ($datos['recientes'] as $juego) {
                echo '<a href="index.php?c=Juegos&m=ver&id=' . $juego['id'] . '" class="boton boton-secundario">';
                echo htmlspecialchars($juego['nombre']);
                echo '</a>';
            }
            echo '</div>';
        }
        ?>

        <h3>Todos los Juegos</h3>
        <?php
        if (!empty($datos['todos'])) {
            echo '<div class="grupo-botones">';
            foreach ($datos['todos'] as $juego) {
                echo '<a href="index.php?c=Juegos&m=ver&id=' . $juego['id'] . '" class="boton boton-primario">';
                echo htmlspecialchars($juego['nombre']);
                echo '</a>';
            }
            echo '</div>';
        } else {
            echo '<p class="texto-centro">No hay juegos disponibles.</p>';
        }
        ?>
    </div>
</body>

</html>