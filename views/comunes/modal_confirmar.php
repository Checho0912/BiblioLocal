<div class="modal fade" id="modalConfirmarAccion" tabindex="-1" aria-labelledby="modalConfirmarTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="modalConfirmarTitulo">Confirmar acción</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST" action="acciones.php" id="formConfirmarAccion">
                <?php echo csrfInput(); ?>
                <input type="hidden" name="modulo" id="confirmarModuloInput">
                <input type="hidden" name="accion" id="confirmarAccionInput">
                <input type="hidden" name="origen" id="confirmarOrigenInput">
                <input type="hidden" name="id" id="confirmarIdInput">
                <div class="modal-body">
                    <p class="mb-0" id="modalConfirmarMensaje">¿Deseas continuar con esta acción?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="modalConfirmarBoton">Confirmar</button>
                </div>
            </form>
        </div>
    </div>
</div>
