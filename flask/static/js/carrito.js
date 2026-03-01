document.addEventListener('DOMContentLoaded', () => {
    console.log("Carrito JS Loaded");

    const form = document.getElementById('pagoForm');
    if (form) {
        const inputs = form.querySelectorAll('input');
        const btnFinalizar = document.getElementById('btnFinalizarPago');

        inputs.forEach(input => {
            input.addEventListener('input', () => {
                let allFilled = true;
                inputs.forEach(i => {
                    if (i.value.trim() === '') allFilled = false;
                });
                btnFinalizar.disabled = !allFilled;
            });
        });

        // Opcional: Para cerrar el modal al hacer click (simulando pago exitoso)
        btnFinalizar.addEventListener('click', () => {
            alert('¡Pago procesado exitosamente!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('pagoModal'));
            modal.hide();
        });
    }
});
