<?php
/**
 * PÁGINA EDITAR SUSCRIPCIÓN - CRUD: ACTUALIZAR (Update)
 * 
 * Esta página permite modificar suscripciones existentes en la base de datos
 * Primero carga los datos actuales y luego permite actualizarlos
 */

// Incluimos el archivo de configuración de la base de datos
require_once 'config/database.php';

// Variables para almacenar mensajes y datos
$mensaje = '';
$tipoMensaje = '';
$errores = [];
$suscripcion = null;

// Verificamos que se haya recibido un ID válido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: suscripciones.php?mensaje=error');
    exit;
}

$id = (int)$_GET['id'];

// Obtenemos la conexión a la base de datos
$conexion = getConexion();

// Si el formulario fue enviado (método POST), procesamos la actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Obtenemos y limpiamos los datos del formulario
    $nombre_completo = trim($_POST['nombre_completo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tipo_suscripcion = $_POST['tipo_suscripcion'] ?? '';
    $direccion_envio = trim($_POST['direccion_envio'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');
    $codigo_postal = trim($_POST['codigo_postal'] ?? '');
    $fecha_inicio = $_POST['fecha_inicio'] ?? '';
    $estado = $_POST['estado'] ?? 'activa';
    
    // Validación de campos obligatorios
    if (empty($nombre_completo)) {
        $errores[] = 'El nombre completo es obligatorio';
    }
    
    if (empty($email)) {
        $errores[] = 'El email es obligatorio';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no tiene un formato válido';
    }
    
    if (empty($tipo_suscripcion)) {
        $errores[] = 'Debes seleccionar un tipo de suscripción';
    }
    
    if (empty($direccion_envio)) {
        $errores[] = 'La dirección de envío es obligatoria';
    }
    
    if (empty($ciudad)) {
        $errores[] = 'La ciudad es obligatoria';
    }
    
    if (empty($codigo_postal)) {
        $errores[] = 'El código postal es obligatorio';
    }
    
    if (empty($fecha_inicio)) {
        $errores[] = 'La fecha de inicio es obligatoria';
    }
    
    // Si no hay errores de validación, procedemos a actualizar la base de datos
    if (empty($errores)) {
        try {
            // Preparamos la consulta SQL UPDATE con placeholders
            $sql = "UPDATE suscripciones SET 
                    nombre_completo = :nombre_completo,
                    email = :email,
                    tipo_suscripcion = :tipo_suscripcion,
                    direccion_envio = :direccion_envio,
                    ciudad = :ciudad,
                    codigo_postal = :codigo_postal,
                    fecha_inicio = :fecha_inicio,
                    estado = :estado
                    WHERE id = :id";
            
            $stmt = $conexion->prepare($sql);
            
            // Vinculamos todos los parámetros
            $stmt->bindParam(':nombre_completo', $nombre_completo);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':tipo_suscripcion', $tipo_suscripcion);
            $stmt->bindParam(':direccion_envio', $direccion_envio);
            $stmt->bindParam(':ciudad', $ciudad);
            $stmt->bindParam(':codigo_postal', $codigo_postal);
            $stmt->bindParam(':fecha_inicio', $fecha_inicio);
            $stmt->bindParam(':estado', $estado);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            
            // Ejecutamos la actualización
            if ($stmt->execute()) {
                // Redirigimos con mensaje de éxito
                header('Location: suscripciones.php?mensaje=actualizada');
                exit;
            } else {
                $mensaje = 'Error al actualizar la suscripción';
                $tipoMensaje = 'error';
            }
            
        } catch (PDOException $e) {
            // Manejamos error de email duplicado
            if ($e->getCode() == 23000) {
                $errores[] = 'Este email ya está registrado por otra suscripción';
            } else {
                $mensaje = 'Error de base de datos: ' . $e->getMessage();
                $tipoMensaje = 'error';
            }
        }
    }
}

// Cargamos los datos actuales de la suscripción para mostrarlos en el formulario
try {
    $sql = "SELECT * FROM suscripciones WHERE id = :id";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $suscripcion = $stmt->fetch();
    
    // Si no se encuentra la suscripción, redirigimos
    if (!$suscripcion) {
        header('Location: suscripciones.php?mensaje=error');
        exit;
    }
} catch (PDOException $e) {
    $mensaje = 'Error al cargar la suscripción: ' . $e->getMessage();
    $tipoMensaje = 'error';
}

// Si venimos de un POST, usamos los datos del POST, si no, los de la base de datos
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $datos = $_POST;
} else {
    $datos = $suscripcion;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Suscripción - Moda Argentina</title>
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
            <h2>Editar Suscripción #<?php echo $id; ?></h2>
            
            <!-- Mostrar errores de validación si existen -->
            <?php if (!empty($errores)): ?>
                <div class="mensaje mensaje-error">
                    <strong>Por favor corrige los siguientes errores:</strong>
                    <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                        <?php foreach ($errores as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <!-- Mostrar mensaje general si existe -->
            <?php if ($mensaje != ''): ?>
                <div class="mensaje mensaje-<?php echo $tipoMensaje; ?>">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <!-- Formulario para editar suscripción -->
            <form class="formulario" method="POST" action="editar-suscripcion.php?id=<?php echo $id; ?>">
                
                <div class="campo-formulario">
                    <label for="nombre_completo">Nombre Completo *</label>
                    <input type="text" 
                           id="nombre_completo" 
                           name="nombre_completo" 
                           value="<?php echo htmlspecialchars($datos['nombre_completo']); ?>"
                           required>
                </div>

                <div class="campo-formulario">
                    <label for="email">Email *</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="<?php echo htmlspecialchars($datos['email']); ?>"
                           required>
                </div>

                <div class="campo-formulario">
                    <label for="tipo_suscripcion">Tipo de Suscripción *</label>
                    <select id="tipo_suscripcion" name="tipo_suscripcion" required>
                        <option value="">Selecciona un tipo</option>
                        <option value="mensual" <?php echo ($datos['tipo_suscripcion'] == 'mensual') ? 'selected' : ''; ?>>
                            Mensual - $3,500/mes
                        </option>
                        <option value="trimestral" <?php echo ($datos['tipo_suscripcion'] == 'trimestral') ? 'selected' : ''; ?>>
                            Trimestral - $9,500 (10% descuento)
                        </option>
                        <option value="anual" <?php echo ($datos['tipo_suscripcion'] == 'anual') ? 'selected' : ''; ?>>
                            Anual - $35,000 (15% descuento)
                        </option>
                    </select>
                </div>

                <div class="campo-formulario">
                    <label for="direccion_envio">Dirección de Envío *</label>
                    <input type="text" 
                           id="direccion_envio" 
                           name="direccion_envio" 
                           value="<?php echo htmlspecialchars($datos['direccion_envio']); ?>"
                           required>
                </div>

                <div class="campo-formulario">
                    <label for="ciudad">Ciudad *</label>
                    <input type="text" 
                           id="ciudad" 
                           name="ciudad" 
                           value="<?php echo htmlspecialchars($datos['ciudad']); ?>"
                           required>
                </div>

                <div class="campo-formulario">
                    <label for="codigo_postal">Código Postal *</label>
                    <input type="text" 
                           id="codigo_postal" 
                           name="codigo_postal" 
                           value="<?php echo htmlspecialchars($datos['codigo_postal']); ?>"
                           required>
                </div>

                <div class="campo-formulario">
                    <label for="fecha_inicio">Fecha de Inicio *</label>
                    <input type="date" 
                           id="fecha_inicio" 
                           name="fecha_inicio" 
                           value="<?php echo htmlspecialchars($datos['fecha_inicio']); ?>"
                           required>
                </div>

                <div class="campo-formulario">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado">
                        <option value="activa" <?php echo ($datos['estado'] == 'activa') ? 'selected' : ''; ?>>
                            Activa
                        </option>
                        <option value="inactiva" <?php echo ($datos['estado'] == 'inactiva') ? 'selected' : ''; ?>>
                            Inactiva
                        </option>
                    </select>
                </div>

                <div class="campo-formulario">
                    <button type="submit" class="boton">Guardar Cambios</button>
                    <a href="suscripciones.php" class="boton boton-secundario">Cancelar</a>
                </div>

                <p style="color: #666; font-size: 0.9rem; margin-top: 1rem;">
                    * Campos obligatorios
                </p>

            </form>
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