document.addEventListener('DOMContentLoaded', () => {
    // 1. Configurar la fecha máxima de nacimiento como 'hoy'
    const fechaInput = document.getElementById('fechaNacimiento');
    if (fechaInput) {
        const hoy = new Date();
        const mm = String(hoy.getMonth() + 1).padStart(2, '0');
        const dd = String(hoy.getDate()).padStart(2, '0');
        const yyyy = hoy.getFullYear();

        const fechaMaxima = `${yyyy}-${mm}-${dd}`;
        fechaInput.max = fechaMaxima;
    }

    // 2. Mostrar el modal automáticamente para que sea la interacción principal
    const registerModalElement = document.getElementById('registerModal');
    let registerModalInstance = null;

    if (registerModalElement) {
        registerModalInstance = new bootstrap.Modal(registerModalElement);
        // Pequeño retraso para que la animación se vea fluida al cargar
        setTimeout(() => {
            registerModalInstance.show();
        }, 150);
    }

    // 3. Funcionalidad para mostrar/ocultar contraseña
    const togglePasswordBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');

    if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
        togglePasswordBtn.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            if (type === 'text') {
                togglePasswordIcon.classList.remove('bi-eye');
                togglePasswordIcon.classList.add('bi-eye-slash');
            } else {
                togglePasswordIcon.classList.remove('bi-eye-slash');
                togglePasswordIcon.classList.add('bi-eye');
            }
        });
    }

    // 4. Manejo del envío del formulario
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();

            // Aquí iría la lógica AJAX para enviar los datos al backend (Flask)
            // fetch('/api/registro', { method: 'POST', body: ... })

            // Simulación visual de procesamiento
            const btnSubmit = registerForm.querySelector('.btn-register');
            const originalText = btnSubmit.innerHTML;

            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Procesando...';
            btnSubmit.disabled = true;

            setTimeout(() => {
                alert('¡Registro exitoso! Por favor inicia sesión.');

                // Restaurar botón
                btnSubmit.innerHTML = originalText;
                btnSubmit.disabled = false;

                // Redirigir al inicio de sesión
                window.location.href = '/login';
            }, 1200);
        });
    }
});
