document.addEventListener('DOMContentLoaded', function() {
    
    // Seleccionamos el botón que activará el cambio
    const botonCambiar = document.querySelector('#boton-cambiar-plan');
    
    // Seleccionamos el contenedor donde cambiaremos el contenido y el color
    const contenidoDinamico = document.querySelector('#contenido-dinamico');
    
    let estadoAlternativo = false;
    
    // Definimos los dos textos que alternaremos
    const textoOriginal = 'Nuestro plan mensual te permite acceder a contenido exclusivo cada mes. Cancela cuando quieras sin compromisos.';
    const textoAlternativo = '¡El plan anual te ofrece 2 meses gratis! Acceso completo por todo un año con un ahorro del 15%.';
    
    // Verificamos que los elementos existan antes de continuar
    // Esto previene errores si algún elemento no se encuentra en el DOM
    if (!botonCambiar || !contenidoDinamico) {
        console.error('No se encontraron los elementos necesarios para el Ejercicio 2');
        return;
    }
    
    // Cada vez que el usuario haga clic en el botón, se ejecutará esta función
    botonCambiar.addEventListener('click', function() {
        
        // Alternamos el estado
        estadoAlternativo = !estadoAlternativo;
        
        if (estadoAlternativo) {
            // Estado alternativo (Plan anual)
            
            // Cambiamos el contenido del texto
            contenidoDinamico.querySelector('p').textContent = textoAlternativo;
            
            // CAMBIO DE COLOR: Modificamos el color de fondo del contenedor
            contenidoDinamico.style.backgroundColor = '#667eea'; // Morado
            contenidoDinamico.style.color = '#ffffff'; // Texto blanco
            
            // También podemos cambiar el color del título
            contenidoDinamico.querySelector('h3').style.color = '#ffffff';
            
            // Cambiamos el texto del botón para indicar qué hará el próximo clic
            botonCambiar.textContent = 'Ver Plan Mensual';
            botonCambiar.style.backgroundColor = '#28a745'; // Verde
            
            // Log para verificar el cambio (útil durante el desarrollo)
            console.log('Ejercicio 2: Cambiado a estado alternativo (Plan Anual)');
            console.log('Color cambiado a morado (#667eea)');
            
        } else {
            // Estado original (Plan mensual)
            
            // Restauramos el contenido original
            contenidoDinamico.querySelector('p').textContent = textoOriginal;
            
            // CAMBIO DE COLOR: Restauramos los colores originales
            contenidoDinamico.style.backgroundColor = '#f0f0f0'; // Gris claro
            contenidoDinamico.style.color = '#333'; // Texto oscuro
            
            // Restauramos el color del título
            contenidoDinamico.querySelector('h3').style.color = '#2c2c2c';
            
            // Restauramos el texto y color del botón
            botonCambiar.textContent = 'Ver Plan Anual';
            botonCambiar.style.backgroundColor = '#667eea'; // Morado original
            
            // Log para verificar el cambio
            console.log('Ejercicio 2: Cambiado a estado original (Plan Mensual)');
            console.log('Color cambiado a gris (#f0f0f0)');
        }
        
        // Mensaje en consola que confirma que el ejercicio funciona correctamente
        console.log('Contenido y color modificados exitosamente');
    });
});