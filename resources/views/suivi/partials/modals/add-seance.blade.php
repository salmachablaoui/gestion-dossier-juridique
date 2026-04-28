<div id="addSeanceModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-calendar-plus"></i> Ajouter une séance</h3>
            <button class="modal-close" onclick="closeModal('addSeanceModal')">&times;</button>
        </div>
        <form id="addSeanceForm" method="POST">
            @csrf
            <div class="form-group">
                <label><i class="fas fa-calendar-alt"></i> Date et heure <span class="required">*</span></label>
                <input type="datetime-local" name="date_seance" class="form-control" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-align-left"></i> Description <span class="required">*</span></label>
                <textarea name="description" rows="3" class="form-control" required placeholder="Décrivez l'objet de la séance..."></textarea>
            </div>
            <div class="form-group">
                <label><i class="fas fa-gavel"></i> Décision (optionnel)</label>
                <textarea name="decision" rows="2" class="form-control" placeholder="Décision prise lors de la séance..."></textarea>
            </div>
            <div class="form-group">
                <label><i class="fas fa-sticky-note"></i> Notes (optionnel)</label>
                <textarea name="notes" rows="2" class="form-control" placeholder="Notes supplémentaires..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('addSeanceModal')">
                    <i class="fas fa-times"></i> Annuler
                </button>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>