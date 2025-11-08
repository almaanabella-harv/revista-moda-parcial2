<?php
/**
 * PÁGINA ELIMINAR SUSCRIPCIÓN - CRUD: ELIMINAR (Delete)
 * 
 * Esta página se encarga de eliminar suscripciones de la base de datos
 * Recibe el ID por GET y ejecuta la eliminación
 * 
 * IMPORTANTE: En suscripciones.php el botón "Eliminar" ya tiene una confirmación
 * con JavaScript (confirm), así que aquí procedemos directamente a eliminar
 */

// Incluimos el archivo de configuración de la base de datos
require_once 'config/database.php';

// Verificamos que se haya recibido un ID válido por GET
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Si no hay ID, redirigimos con mensaje de error
    header('Location: suscripciones.php?mensaje=error');
    exit;
}

// Convertimos el ID a entero para mayor seguridad
$id = (int)$_GET['id'];

try {
    // Obtenemos la conexión a la base de datos
    $conexion = getConexion();
    
    // Primero verificamos que la suscripción existe
    $sqlVerificar = "SELECT id FROM suscripciones WHERE id = :id";
    $stmtVerificar = $conexion->prepare($sqlVerificar);
    $stmtVerificar->bindParam(':id', $id, PDO::PARAM_INT);
    $stmtVerificar->execute();
    
    // Si no existe la suscripción, redirigimos con error
    if ($stmtVerificar->rowCount() == 0) {
        header('Location: suscripciones.php?mensaje=error');
        exit;
    }
    
    // Preparamos la consulta DELETE
    $sql = "DELETE FROM suscripciones WHERE id = :id";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    // Ejecutamos la eliminación
    if ($stmt->execute()) {
        // Éxito: redirigimos con mensaje de confirmación
        header('Location: suscripciones.php?mensaje=eliminada');
        exit;
    } else {
        // Error en la ejecución: redirigimos con mensaje de error
        header('Location: suscripciones.php?mensaje=error');
        exit;
    }
    
} catch (PDOException $e) {
    // Si hay algún error de base de datos, lo registramos y redirigimos
    // En un entorno de producción, esto debería registrarse en un archivo de log
    error_log("Error al eliminar suscripción: " . $e->getMessage());
    header('Location: suscripciones.php?mensaje=error');
    exit;
}

// Esta línea nunca debería alcanzarse, pero por seguridad agregamos una redirección final
header('Location: suscripciones.php');
exit;
?>