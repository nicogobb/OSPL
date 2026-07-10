<div class="modal fade" id="modalRechazo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class='fa-solid fa-circle-xmark'></i> Rechazar / Invalidar</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form method="POST" id="formRechazo">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Motivo de rechazo <span class="text-danger">*</span></label>
                        <textarea name="motivo" class="form-control" rows="3" required
                                  placeholder="Ingrese el motivo..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <i class='fa-solid fa-check'></i> Confirmar rechazo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmarRechazo(url) {
    $('#formRechazo').attr('action', url);
    $('#modalRechazo').modal('show');
}
</script>
@endpush
