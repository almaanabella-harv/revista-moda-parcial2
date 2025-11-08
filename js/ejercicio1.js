// Esperamos a que todo el DOM esté completamente cargado antes de ejecutar el código
document.addEventListener('DOMContentLoaded', function() {
    // Seleccionamos el elemento h1 que está dentro de la sección hero
    // Este es el título principal de nuestra página
    const tituloPrincipal = document.querySelector('.hero h1');
    
    // Guardamos el contenido original del título para poder volver a él si queremos
    const textoOriginal = tituloPrincipal.textContent;
    
    // Definimos el nuevo texto que queremos mostrar
    const textoNuevo = '¡Bienvenida a la Moda Argentina!';
    
    // Usamos setTimeout para ejecutar el cambio después de 3000 milisegundos (3 segundos)
    // Esto da tiempo al usuario de ver el título original primero
    setTimeout(function() {
        
        // Modificamos el contenido del elemento seleccionado
        tituloPrincipal.textContent = textoNuevo;
        
        // También podemos añadir un efecto visual cambiando el estilo
        tituloPrincipal.style.transition = 'all 0.5s ease';
        tituloPrincipal.style.transform = 'scale(1.05)';
        
        // Mostramos en la consola que el cambio se realizó (útil para debugging)
        console.log('Ejercicio 1 completado: El título ha sido modificado');
        console.log('Texto original:', textoOriginal);
        console.log('Texto nuevo:', textoNuevo);
        
    }, 3000);
    
    // Nota: Este ejercicio demuestra las habilidades básicas de:
    // 1. Seleccionar elementos del DOM con querySelector
    // 2. Modificar el contenido de un elemento con textContent
    // 3. Cambiar estilos CSS dinámicamente con style
    // 4. Usar setTimeout para ejecutar código después de un tiempo
    
});