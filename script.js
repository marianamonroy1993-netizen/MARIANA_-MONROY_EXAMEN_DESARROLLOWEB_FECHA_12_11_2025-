// Requerimiento: Utilice JavaScript para validar que los campos no estén vacíos antes de enviar el formulario.

document.addEventListener('DOMContentLoaded', function() {
    // Obtener el formulario por su ID
    const form = document.getElementById('registroForm');
    // Obtener el div para mostrar mensajes de error
    const errorMessage = document.getElementById('error-message');

    // Escuchar el evento de envío del formulario
    form.addEventListener('submit', function(event) {
        
        // Limpiar mensajes de error previos
        errorMessage.textContent = '';
        
        // Obtener los valores de los campos
        const nombre = document.getElementById('nombre').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value.trim();
        
        // Variable para rastrear si hay errores
        let hasError = false;
        
        // 1. Validar el campo Nombre
        if (nombre === '') {
            errorMessage.textContent += 'El campo Nombre no puede estar vacío. ';
            hasError = true;
        }

        // 2. Validar el campo Correo Electrónico
        if (email === '') {
            // Nota: Podrías añadir una validación de formato de email más compleja aquí.
            errorMessage.textContent += 'El campo Correo Electrónico no puede estar vacío. ';
            hasError = true;
        }

        // 3. Validar el campo Contraseña
        if (password === '') {
            errorMessage.textContent += 'El campo Contraseña no puede estar vacío. ';
            hasError = true;
        }

        // Si hay algún error (hasError es true), previene el envío del formulario
        if (hasError) {
            event.preventDefault(); // Detiene el envío a procesar.php
        }
        
        // Si no hay errores, el formulario se envía al archivo 'procesar.php'
    });
});