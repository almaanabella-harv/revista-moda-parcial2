# Revista de Moda Argentina - Sistema de Suscripciones

## Descripción del Proyecto
Sitio web para gestionar suscripciones a una revista de moda argentina. Incluye sistema CRUD completo (Crear, Leer, Actualizar, Eliminar) con conexión a base de datos MySQL y ejercicios de manipulación del DOM con JavaScript.

## Requisitos Previos
- XAMPP instalado en tu computadora
- Navegador web moderno (Chrome, Firefox, Edge)
- Editor de texto o IDE (Visual Studio Code recomendado)

## Pasos para Instalar y Ejecutar el Proyecto

### 1. Instalar XAMPP
Si aún no tienes XAMPP instalado:
- Descarga XAMPP desde https://www.apachefriends.org/
- Ejecuta el instalador y sigue las instrucciones
- Asegúrate de instalar Apache y MySQL

### 2. Iniciar los Servicios
- Abre el Panel de Control de XAMPP
- Inicia el servicio Apache (botón Start)
- Inicia el servicio MySQL (botón Start)
- Verifica que ambos servicios estén corriendo (deben aparecer en verde)

### 3. Preparar los Archivos del Proyecto
- Copia toda la carpeta del proyecto en la ruta: `C:\xampp\htdocs\`
- La ruta final debería ser algo como: `C:\xampp\htdocs\revista-moda\`
- Asegúrate de que todos los archivos estén dentro de esta carpeta

### 4. Crear la Base de Datos
- Abre tu navegador web
- Accede a phpMyAdmin: http://localhost/phpmyadmin
- Haz clic en "Nueva" en el panel izquierdo para crear una base de datos
- Nombre de la base de datos: `revista_moda`
- Cotejamiento: `utf8mb4_general_ci`
- Haz clic en "Crear"

### 5. Importar la Estructura de la Base de Datos
- Selecciona la base de datos `revista_moda` que acabas de crear
- Haz clic en la pestaña "SQL" en la parte superior
- Copia y pega el siguiente código SQL:

```sql
CREATE TABLE suscripciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    tipo_suscripcion ENUM('mensual', 'trimestral', 'anual') NOT NULL,
    direccion_envio VARCHAR(255) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    codigo_postal VARCHAR(10) NOT NULL,
    fecha_inicio DATE NOT NULL,
    estado ENUM('activa', 'inactiva') DEFAULT 'activa',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

- Haz clic en "Continuar" para ejecutar el script
- Verifica que la tabla se haya creado correctamente

### 6. Configurar la Conexión a la Base de Datos
- Abre el archivo `config/database.php`
- Verifica que los datos de conexión sean correctos:
  - Servidor: `localhost`
  - Usuario: `root`
  - Contraseña: (dejar vacío por defecto en XAMPP)
  - Base de datos: `revista_moda`

### 7. Acceder al Sitio Web
- Abre tu navegador
- Escribe en la barra de direcciones: http://localhost/revista-moda/
- Deberías ver la página principal de la revista

## Estructura del Proyecto

```
revista-moda/
│
├── index.php                 # Página principal
├── suscripciones.php        # Listado de suscripciones (CRUD - Read)
├── crear-suscripcion.php    # Formulario para crear (CRUD - Create)
├── editar-suscripcion.php   # Formulario para editar (CRUD - Update)
├── eliminar-suscripcion.php # Eliminar suscripción (CRUD - Delete)
├── tarjeta-informativa.html # Ejercicio adicional: Card con Flexbox
│
├── config/
│   └── database.php         # Configuración de conexión a BD
│
├── css/
│   └── estilos.css          # Estilos del sitio
│
├── js/
│   ├── ejercicio1.js        # Ejercicio 1: Seleccionar y modificar
│   └── ejercicio2.js        # Ejercicio 2: Botón con cambio de contenido
│
├── images/                  # Carpeta de imágenes
│   ├── pexels-azia-be-380090195-14610788.jpg      # Imagen para card
│   └── pexels-aymane-hanni-2148955127-30366141.jpg # Imagen de fondo
│
└── README.md                # Este archivo
```

## Imágenes Requeridas

El proyecto requiere dos imágenes específicas que debes colocar en la carpeta `images/`:

1. **pexels-azia-be-380090195-14610788.jpg** - Imagen para la tarjeta informativa en la sección "Sobre Nuestra Revista"
2. **pexels-aymane-hanni-2148955127-30366141.jpg** - Imagen de fondo decorativa (aparece sutilmente en todas las páginas)

### Cómo agregar las imágenes:
1. Crea una carpeta llamada `images` en la raíz del proyecto: `revista-moda/images/`
2. Descarga las imágenes de Pexels y guárdalas con los nombres exactos mencionados arriba
3. Si no tienes acceso a esas imágenes específicas, puedes usar cualquier imagen de moda que te guste, solo asegúrate de usar los mismos nombres de archivo

## Funcionalidades Implementadas

### Sistema CRUD Completo
- **Crear**: Formulario para registrar nuevas suscripciones
- **Leer**: Visualización de todas las suscripciones en una tabla
- **Actualizar**: Edición de suscripciones existentes
- **Eliminar**: Borrado de suscripciones con confirmación

### Ejercicios de JavaScript
- **Ejercicio 1**: En la página principal, el título de bienvenida cambia automáticamente después de 3 segundos, demostrando la selección y modificación de elementos del DOM
- **Ejercicio 2**: En la sección de planes, hay un botón que al hacer clic cambia el contenido del texto descriptivo y alterna los colores de fondo

## Solución de Problemas Comunes

### Error: "No se puede conectar a la base de datos"
- Verifica que MySQL esté corriendo en XAMPP
- Confirma que creaste la base de datos `revista_moda`
- Revisa las credenciales en `config/database.php`

### Error: "Página no encontrada"
- Asegúrate de que los archivos estén en `C:\xampp\htdocs\revista-moda\`
- Verifica que Apache esté corriendo en XAMPP
- Intenta acceder a http://localhost primero para confirmar que Apache funciona

### Los estilos CSS no se cargan
- Verifica que la carpeta `css/` esté en la raíz del proyecto
- Revisa que el archivo `estilos.css` exista dentro de la carpeta
- Refresca la página con Ctrl+F5

### El JavaScript no funciona
- Abre la consola del navegador (F12) para ver errores
- Verifica que los archivos JS estén en la carpeta `js/`
- Confirma que las rutas en los archivos HTML sean correctas

## Datos de Prueba
Puedes usar estos datos para probar el sistema:

- Nombre: María González
- Email: maria@email.com
- Tipo: Mensual
- Dirección: Av. Corrientes 1234
- Ciudad: Buenos Aires
- Código Postal: C1043

## Créditos
Proyecto desarrollado para la materia de desarrollo web con requisitos de CRUD y manipulación del DOM con JavaScript.