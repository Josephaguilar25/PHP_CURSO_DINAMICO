// script.js

document.getElementById('contactForm').addEventListener('submit', function(e) {
    // Prevenir el envio por defecto del formulario
    e.preventDefault();

    // Obtener los valores de los campos
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const message = document.getElementById('message').value;

    // Validacion con JavaScript
    if (!name || !email || !message) {
        alert('Todos los campos son obligatorios.');
        return;
    }

    // Validar el correo electronico
    const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (!emailPattern.test(email)) {
        alert('Por favor ingrese un correo electronico valido.');
        return;
    }

    // Si todo es valido se debe de enviar el formulario
    this.submit();
});
