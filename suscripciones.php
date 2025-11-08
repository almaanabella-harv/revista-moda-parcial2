<?php
/**
 * PÁGINA DE SUSCRIPCIONES - CRUD: LEER (Read)
 * 
 * Esta página muestra todas las suscripciones registradas en la base de datos
 * Permite visualizar la información completa y acceder a las opciones de editar y eliminar
 */

// Incluimos el archivo de configuración de la base de datos
require_once 'config/database.php';

// Obtenemos la conexión a la base de datos
$conexion = getConexion();

// Variable para almacenar mensajes de éxito o error
$mensaje = '';
$tipoMensaje = '';

// Verificamos si hay un mensaje en la URL (viene de crear, editar o eliminar)
if (isset($_GET['mensaje'])) {
    switch ($_GET['mensaje']) {
        case 'creada':
            $mensaje = '¡Suscripción creada exitosamente!';
            $tipoMensaje = 'exito';
            break;
        case 'actualizada':
            $mensaje = '¡Suscripción actualizada correctamente!';
            $tipoMensaje = 'exito';
            break;
        case 'eliminada':
            $mensaje = 'La suscripción ha sido eliminada.';
            $tipoMensaje = 'info';
            break;
        case 'error':
            $mensaje = 'Hubo un error al procesar la operación.';
            $tipoMensaje = 'error';
            break;
    }
}

// Preparamos y ejecutamos la consulta para obtener todas las suscripciones
// Ordenamos por fecha de registro, mostrando las más recientes primero
try {
    $sql = "SELECT * FROM suscripciones ORDER BY fecha_registro DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    $suscripciones = $stmt->fetchAll();
} catch (PDOException $e) {
    $mensaje = "Error al obtener las suscripciones: " . $e->getMessage();
    $tipoMensaje = 'error';
    $suscripciones = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Suscripciones - Moda Argentina</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- Header con navegación -->
    <header>
        <div class="contenedor">
            <nav>
                <div class="logo">Moda Argentina</div>
                <ul class="menu">
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="suscripciones.php">Suscripciones</a></li>
                    <li><a href="crear-suscripcion.php">Suscribirse</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Sección principal -->
    <main class="contenedor">
        <section class="seccion">
            <h2>Gestión de Suscripciones</h2>
            
            <!-- Mostrar mensaje si existe -->
            <?php if ($mensaje != ''): ?>
                <div class="mensaje mensaje-<?php echo $tipoMensaje; ?>">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <!-- Botón para crear nueva suscripción -->
            <p>
                <a href="crear-suscripcion.php" class="boton">+ Nueva Suscripción</a>
            </p>

            <!-- Verificar si hay suscripciones para mostrar -->
            <?php if (count($suscripciones) > 0): ?>
                
                <div class="tabla-contenedor">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre Completo</th>
                                <th>Email</th>
                                <th>Tipo</th>
                                <th>Ciudad</th>
                                <th>Fecha Inicio</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($suscripciones as $suscripcion): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($suscripcion['id']); ?></td>
                                    <td><?php echo htmlspecialchars($suscripcion['nombre_completo']); ?></td>
                                    <td><?php echo htmlspecialchars($suscripcion['email']); ?></td>
                                    <td><?php echo ucfirst(htmlspecialchars($suscripcion['tipo_suscripcion'])); ?></td>
                                    <td><?php echo htmlspecialchars($suscripcion['ciudad']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($suscripcion['fecha_inicio'])); ?></td>
                                    <td>
                                        <span class="estado-<?php echo $suscripcion['estado']; ?>">
                                            <?php echo ucfirst(htmlspecialchars($suscripcion['estado'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <!-- Botones de acción para cada suscripción -->
                                        <a href="editar-suscripcion.php?id=<?php echo $suscripcion['id']; ?>" 
                                           class="boton boton-secundario boton-pequeño">
                                            Editar
                                        </a>
                                        <a href="eliminar-suscripcion.php?id=<?php echo $suscripcion['id']; ?>" 
                                           class="boton boton-peligro boton-pequeño"
                                           onclick="return confirm('¿Estás seguro de que deseas eliminar esta suscripción?');">
                                            Eliminar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <p style="margin-top: 2rem; color: #666;">
                    Total de suscripciones: <strong><?php echo count($suscripciones); ?></strong>
                </p>

            <?php else: ?>
                <!-- Mensaje cuando no hay suscripciones -->
                <div class="mensaje mensaje-info">
                    <p>No hay suscripciones registradas aún.</p>
                    <p>Haz clic en "Nueva Suscripción" para crear la primera.</p>
                </div>
            <?php endif; ?>

        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="contenedor">
            <p>&copy; 2024 Moda Argentina. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>