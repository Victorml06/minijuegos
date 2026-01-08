<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Juego</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <div class="contenedor">
        <?php if ($datos): ?>
            <h1>
                <?php echo htmlspecialchars($datos['nombre']); ?>
            </h1>

            <table class="tabla-detalle">
                <tr>
                    <th>Descripción</th>
                    <td>
                        <?php echo htmlspecialchars($datos['descripcion']); ?>
                    </td>
                </tr>
                <tr>
                    <th>Tipo</th>
                    <td>
                        <?php echo htmlspecialchars($datos['tipo']); ?>
                    </td>
                </tr>
            </table>

        <?php else: ?>
            <h1>Juego no encontrado</h1>
            <p class="texto-centro">El juego que buscas no existe.</p>
        <?php endif; ?>

        <div class="grupo-botones" style="margin-top: 20px;">
            <a href="index.php?c=Juegos&m=listar" class="boton boton-primario">Volver a la lista</a>
        </div>
    </div>
</body>

</html>