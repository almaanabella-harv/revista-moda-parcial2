<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moda Argentina - Revista de Tendencias</title>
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

    <!-- Sección Hero - Aquí se aplica el EJERCICIO 1 de JS -->
    <section class="hero">
        <div class="contenedor">
            <!-- Este h1 será modificado automáticamente por ejercicio1.js después de 3 segundos -->
            <h1>Revista de Moda Argentina</h1>
            <p>Las últimas tendencias, diseñadores nacionales y estilo urbano</p>
        </div>
    </section>

    <!-- Contenido principal -->
    <main class="contenedor">
        
        <!-- Presentación de la revista con Card Informativa -->
        <section class="seccion">
            <h2>Sobre Nuestra Revista</h2>
            
            <!-- Card Informativa (Ejercicio Maquetacion CSS) -->
            <div class="card-informativa">
                <div class="card-imagen">
                    <img src="images/pexels-azia-be-380090195-14610788.jpg" alt="Diseño de Moda Argentina">
                </div>
                <div class="card-contenido">
                    <h3 class="card-titulo">Elegancia Argentina</h3>
                    <p class="card-descripcion">
                        Descubre el arte y la elegancia que caracteriza a la moda argentina. 
                        Cada diseño cuenta una historia de creatividad y pasión.
                    </p>
                </div>
            </div>
            
            <p>Bienvenidos a Moda Argentina, la revista líder en tendencias Misioneritas.</p>
        </section>

        <!-- Planes de suscripción con EJERCICIO 2 de JS -->
        <section class="seccion">
            <h2>Nuestros Planes de Suscripción</h2>
            
            <!-- Contenedor dinámico que será modificado por ejercicio2.js -->
            <div id="contenido-dinamico" class="contenido-dinamico">
                <h3>Plan Destacado del Mes</h3>
                <p>Nuestro plan mensual te permite acceder a contenido exclusivo cada mes. Cancela cuando quieras sin compromisos.</p>
            </div>
            
            <!-- Botón que activa el EJERCICIO 2 - cambia contenido y color -->
            <button id="boton-cambiar-plan" class="boton boton-cambiar">Ver Plan Anual</button>
            
            <!-- Grid con todos los planes disponibles -->
            <div class="planes">
                <div class="plan">
                    <h3>Plan Mensual</h3>
                    <p class="precio">$3,500</p>
                    <ul>
                        <li>✓ Revista digital mensual</li>
                        <li>✓ Acceso a archivo de ediciones pasadas</li>
                        <li>✓ Newsletter semanal</li>
                        <li>✓ Cancela cuando quieras</li>
                    </ul>
                    <a href="crear-suscripcion.php" class="boton">Elegir Plan</a>
                </div>
                
                <div class="plan">
                    <h3>Plan Trimestral</h3>
                    <p class="precio">$9,500</p>
                    <ul>
                        <li>✓ Todo lo del plan mensual</li>
                        <li>✓ 10% de descuento</li>
                        <li>✓ Contenido exclusivo trimestral</li>
                        <li>✓ Invitaciones a eventos virtuales</li>
                    </ul>
                    <a href="crear-suscripcion.php" class="boton">Elegir Plan</a>
                </div>
                
                <div class="plan">
                    <h3>Plan Anual</h3>
                    <p class="precio">$35,000</p>
                    <ul>
                        <li>✓ Todo lo del plan trimestral</li>
                        <li>✓ 15% de descuento (2 meses gratis)</li>
                        <li>✓ Revista física anual de lujo</li>
                        <li>✓ Acceso VIP a eventos presenciales</li>
                    </ul>
                    <a href="crear-suscripcion.php" class="boton">Elegir Plan</a>
                </div>
            </div>
        </section>

        

    </main>

    <!-- Footer -->
    <footer>
        <div class="contenedor">
            <p>&copy; 2024 Moda Argentina. Todos los derechos reservados.</p>
            <p>Proyecto educativo - Desarrollo Web</p>
        </div>
    </footer>

    <!-- Scripts de JavaScript -->
    <!-- EJERCICIO 1: Modifica el título principal después de 3 segundos -->
    <script src="js/ejercicio1.js"></script>
    
    <!-- EJERCICIO 2: Botón que cambia contenido y color al hacer clic -->
    <script src="js/ejercicio2.js"></script>
</body>
</html>