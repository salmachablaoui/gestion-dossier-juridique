<div id="editSeanceModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Modifier la séance</h3>
            <button class="modal-close" onclick="closeModal('editSeanceModal')">&times;</button>
        </div>
        <form id="editSeanceForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label><i class="fas fa-calendar-alt"></i> Date et heure <span class="required">*</span></label>
                <input type="datetime-local" name="date_seance" id="edit_date_seance" class="form-control" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-align-left"></i> Description <span class="required">*</span></label>
                <textarea name="description" id="edit_description" rows="3" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label><i class="fas fa-gavel"></i> Décision</label>
                <textarea name="decision" id="edit_decision" rows="2" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label><i class="fas fa-sticky-note"></i> Notes</label>
                <textarea name="notes" id="edit_notes" rows="2" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label><i class="fas fa-tag"></i> Statut <span class="required">*</span></label>
                <select name="statut" id="edit_statut" class="form-control" required>
                    <option value="programmee">Programmée</option>
                    <option value="realisee">Réalisée</option>
                    <option value="reportee">Reportée</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('editSeanceModal')">
                    <i class="fas fa-times"></i> Annuler
                </button>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>