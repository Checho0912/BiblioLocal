document.addEventListener('DOMContentLoaded', () => {
    // 1. Validación cliente Bootstrap 5 + coincidencia de contraseñas
    document.querySelectorAll('form.needs-validation').forEach((form) => {
        const validarCoincidencia = () => {
            if (!form.hasAttribute('data-password-match-form')) return;
            const source = form.querySelector('[data-password-source]');
            const confirm = form.querySelector('[data-password-confirm]');
            if (!source || !confirm) return;

            if (confirm.value !== '' && source.value !== confirm.value) {
                confirm.setCustomValidity('Las contraseñas no coinciden.');
            } else {
                confirm.setCustomValidity('');
            }
        };

        form.querySelectorAll('[data-password-source], [data-password-confirm]').forEach((input) => {
            input.addEventListener('input', validarCoincidencia);
        });

        form.addEventListener('submit', (event) => {
            validarCoincidencia();
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // 2. Mostrar / ocultar contraseña en el login
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.querySelector(btn.getAttribute('data-toggle-password'));
            if (!target) return;
            const esPassword = target.type === 'password';
            target.type = esPassword ? 'text' : 'password';
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = esPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    });

    // 3. Modal reutilizable de confirmación (POST a acciones.php con CSRF)
    const modalConfirmar = document.getElementById('modalConfirmarAccion');
    if (modalConfirmar) {
        modalConfirmar.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const titulo = trigger.getAttribute('data-confirm-titulo') || 'Confirmar acción';
            const mensaje = trigger.getAttribute('data-confirm-mensaje') || '¿Deseas continuar?';
            const modulo = trigger.getAttribute('data-confirm-modulo') || '';
            const accion = trigger.getAttribute('data-confirm-accion') || '';
            const idValor = trigger.getAttribute('data-confirm-id') || '';
            const origen = trigger.getAttribute('data-confirm-origen') || '';
            const btnClase = trigger.getAttribute('data-confirm-btn-clase') || 'btn-primary';
            const btnTexto = trigger.getAttribute('data-confirm-btn-texto') || 'Confirmar';

            modalConfirmar.querySelector('#modalConfirmarTitulo').textContent = titulo;
            modalConfirmar.querySelector('#modalConfirmarMensaje').textContent = mensaje;
            modalConfirmar.querySelector('#confirmarModuloInput').value = modulo;
            modalConfirmar.querySelector('#confirmarAccionInput').value = accion;
            modalConfirmar.querySelector('#confirmarIdInput').value = idValor;
            modalConfirmar.querySelector('#confirmarOrigenInput').value = origen;

            const btn = modalConfirmar.querySelector('#modalConfirmarBoton');
            btn.className = 'btn ' + btnClase;
            btn.textContent = btnTexto;
        });
    }

    // 4. Relleno dinámico de modales de Libros
    const modalEditarLibro = document.getElementById('modalEditarLibro');
    if (modalEditarLibro) {
        modalEditarLibro.addEventListener('show.bs.modal', (event) => {
            const b = event.relatedTarget;
            if (!b) return;
            modalEditarLibro.querySelector('#editLibroId').value = b.dataset.id || '';
            modalEditarLibro.querySelector('#editLibroTitulo').value = b.dataset.titulo || '';
            modalEditarLibro.querySelector('#editLibroAutor').value = b.dataset.autor || '';
            modalEditarLibro.querySelector('#editLibroEditorial').value = b.dataset.editorial || '';
            modalEditarLibro.querySelector('#editLibroGenero').value = b.dataset.genero || '';
            modalEditarLibro.querySelector('#editLibroIdioma').value = b.dataset.idioma || '';
            modalEditarLibro.querySelector('#editLibroAnio').value = b.dataset.anio || '';
            modalEditarLibro.querySelector('#editLibroDescripcion').value = b.dataset.descripcion || '';
        });
    }

    const modalDetalleLibro = document.getElementById('modalDetalleLibro');
    if (modalDetalleLibro) {
        modalDetalleLibro.addEventListener('show.bs.modal', (event) => {
            const b = event.relatedTarget;
            if (!b) return;
            modalDetalleLibro.querySelector('#detalleLibroTitulo').textContent = b.dataset.titulo || 'Detalle del libro';
            modalDetalleLibro.querySelector('#detalleLibroAutor').textContent = b.dataset.autor || '—';
            modalDetalleLibro.querySelector('#detalleLibroEditorial').textContent = b.dataset.editorial || '—';
            modalDetalleLibro.querySelector('#detalleLibroGenero').textContent = b.dataset.genero || '—';
            modalDetalleLibro.querySelector('#detalleLibroIdioma').textContent = b.dataset.idioma || '—';
            modalDetalleLibro.querySelector('#detalleLibroAnio').textContent = b.dataset.anio || '—';
            modalDetalleLibro.querySelector('#detalleLibroDescripcion').textContent = b.dataset.descripcion || '—';
            modalDetalleLibro.querySelector('#detalleLibroResumen').textContent =
                `${b.dataset.disponibles || 0} disponibles · ${b.dataset.prestados || 0} prestados · ${b.dataset.total || 0} en total`;
        });
    }

    const modalAgregarCopias = document.getElementById('modalAgregarCopiasLibro');
    if (modalAgregarCopias) {
        modalAgregarCopias.addEventListener('show.bs.modal', (event) => {
            const b = event.relatedTarget;
            if (!b) return;
            modalAgregarCopias.querySelector('#agregarCopiasLibroId').value = b.dataset.idLibro || '';
            modalAgregarCopias.querySelector('#agregarCopiasLibroTitulo').textContent = b.dataset.titulo || '';
            modalAgregarCopias.querySelector('#agregarCopiasCantidad').value = 1;
        });
    }

    // 5. Modal de préstamo rápido desde un ejemplar
    const modalPrestarEjemplar = document.getElementById('modalPrestarEjemplar');
    if (modalPrestarEjemplar) {
        modalPrestarEjemplar.addEventListener('show.bs.modal', (event) => {
            const b = event.relatedTarget;
            if (!b) return;
            modalPrestarEjemplar.querySelector('#prestarIdEjemplar').value = b.dataset.idEjemplar || '';
            modalPrestarEjemplar.querySelector('#prestarCodigo').textContent = b.dataset.codigo || '';
            modalPrestarEjemplar.querySelector('#prestarTitulo').textContent = b.dataset.titulo || '';
        });
    }

    // 6. Relleno dinámico de modal Editar Usuario
    const modalEditarUsuario = document.getElementById('modalEditarUsuario');
    if (modalEditarUsuario) {
        modalEditarUsuario.addEventListener('show.bs.modal', (event) => {
            const b = event.relatedTarget;
            if (!b) return;
            modalEditarUsuario.querySelector('#editUsuarioId').value = b.dataset.id || '';
            modalEditarUsuario.querySelector('#editUsuarioNombre').value = b.dataset.nombre || '';
            modalEditarUsuario.querySelector('#editUsuarioTelefono').value = b.dataset.telefono || '';
            modalEditarUsuario.querySelector('#editUsuarioCorreo').value = b.dataset.correo || '';
        });
    }

    // 7. Relleno dinámico de modal Editar Personal
    const modalEditarPersonal = document.getElementById('modalEditarPersonal');
    if (modalEditarPersonal) {
        modalEditarPersonal.addEventListener('show.bs.modal', (event) => {
            const b = event.relatedTarget;
            if (!b) return;
            modalEditarPersonal.querySelector('#editPersonalId').value = b.dataset.id || '';
            modalEditarPersonal.querySelector('#editPersonalNombre').value = b.dataset.nombre || '';
            modalEditarPersonal.querySelector('#editPersonalTelefono').value = b.dataset.telefono || '';
            modalEditarPersonal.querySelector('#editPersonalCorreo').value = b.dataset.correo || '';
        });
    }

    // 8. Filtro rápido en selects grandes (préstamos)
    document.querySelectorAll('[data-filter-select]').forEach((input) => {
        const select = document.querySelector(input.getAttribute('data-filter-select'));
        if (!select) return;
        const opcionesOriginales = Array.from(select.options).map((opt) => ({
            value: opt.value,
            text: opt.text,
        }));

        input.addEventListener('input', () => {
            const termino = input.value.trim().toLowerCase();
            const valorPrevio = select.value;
            select.innerHTML = '';

            opcionesOriginales.forEach((op, idx) => {
                if (idx === 0 || termino === '' || op.text.toLowerCase().includes(termino)) {
                    const optionEl = document.createElement('option');
                    optionEl.value = op.value;
                    optionEl.textContent = op.text;
                    if (op.value === valorPrevio) {
                        optionEl.selected = true;
                    }
                    select.appendChild(optionEl);
                }
            });
        });
    });

    // 9. Rotación suave del ícono en filas desplegables de ejemplares
    document.querySelectorAll('.fila-ejemplares').forEach((collapseEl) => {
        const boton = document.querySelector(`[data-bs-target="#${collapseEl.id}"]`);
        if (!boton) return;

        collapseEl.addEventListener('show.bs.collapse', () => {
            boton.classList.add('desplegado');
        });
        collapseEl.addEventListener('hide.bs.collapse', () => {
            boton.classList.remove('desplegado');
        });
    });
});
