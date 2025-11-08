<?php
/**
 * Archivo de configuración para la conexión a la base de datos
 * Este archivo establece la conexión con MySQL usando PDO
 */

// Configuración de la conexión a la base de datos
define('DB_HOST', 'localhost');     // Servidor de base de datos (localhost para XAMPP)
define('DB_USER', 'root');          // Usuario de MySQL (por defecto en XAMPP)
define('DB_PASS', '');              // Contraseña (vacía por defecto en XAMPP)
define('DB_NAME', 'revista_moda');  // Nombre de la base de datos

/**
 * Función para obtener la conexión a la base de datos
 * Retorna un objeto PDO que permite ejecutar consultas SQL de manera segura
 */
function getConexion() {
    try {
        // Crear la cadena de conexión DSN (Data Source Name)
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        
        // Opciones de configuración de PDO para mejor manejo de errores
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // Lanzar excepciones en caso de error
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // Obtener resultados como arrays asociativos
            PDO::ATTR_EMULATE_PREPARES => false  // Usar prepared statements nativos
        ];
        
        // Crear y retornar la conexión PDO
        $conexion = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        return $conexion;
        
    } catch (PDOException $e) {
        // Si hay un error de conexión, mostrar mensaje amigable
        die("Error de conexión a la base de datos: " . $e->getMessage());
    }
}

/**
 * Función auxiliar para cerrar la conexión
 * En PDO la conexión se cierra automáticamente, pero esta función
 * puede usarse para liberar explícitamente la conexión si es necesario
 */
function cerrarConexion(&$conexion) {
    $conexion = null;
}
?>