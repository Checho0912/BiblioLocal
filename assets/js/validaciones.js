document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[name="telefono"]').forEach(input => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/[^0-9+\-\s]/g, '');
        });
        input.form?.addEventListener('submit', e => {
            const digitos = input.value.replace(/\D/g, '');
            if (digitos.length < 8) {
                e.preventDefault();
                alert('El número de teléfono debe contener al menos 8 dígitos.');
                input.focus();
            }
        });
    });

    const anioInput = document.getElementById('anioLibro');
    if (anioInput) {
        anioInput.form?.addEventListener('submit', e => {
            const val = anioInput.value.trim();
            const anioActual = new Date().getFullYear();
            if (val !== '' && (Number(val) < 1450 || Number(val) > anioActual)) {
                e.preventDefault();
                alert(`El año de publicación debe estar entre 1450 y ${anioActual}.`);
                anioInput.focus();
            }
        });
    }

    const formPass = document.querySelector('input[name="accion"][value="cambiar_contrasena"]')?.form;
    if (formPass) {
        formPass.addEventListener('submit', e => {
            const nueva = formPass.querySelector('input[name="contrasena_nueva"]').value;
            const confirmar = formPass.querySelector('input[name="contrasena_confirmar"]').value;
            if (nueva !== confirmar) {
                e.preventDefault();
                alert('La nueva contraseña y su confirmación no coinciden.');
            }
        });
    }
});