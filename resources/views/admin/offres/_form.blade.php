<div class="row g-4">
    <div class="col-md-8">
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-briefcase text-danger"></i>Informations
            </div>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="admin-label">Titre du poste *</label>
                    <input type="text" name="titre"
                           value="{{ old('titre', $offre->titre ?? '') }}"
                           class="admin-form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="admin-label">Type *</label>
                    <select name="type" class="admin-form-control" required>
                        @foreach(\App\Models\OffreEmploi::typeLabels() as $val => $label)
                            <option value="{{ $val }}"
                                {{ old('type', $offre->type ?? '') === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="admin-label">Description *</label>
                    <textarea name="description" rows="6"
                              class="admin-form-control"
                              required>{{ old('description', $offre->description ?? '') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="admin-label">Compétences requises</label>
                    <textarea name="competences" rows="3"
                              class="admin-form-control">{{ old('competences', $offre->competences ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-toggle-on text-danger"></i>Options
            </div>
            <div class="mb-3">
                <label class="admin-label">Date limite</label>
                <input type="date" name="date_limite"
                       value="{{ old('date_limite',
                           isset($offre) && $offre->date_limite
                               ? $offre->date_limite->format('Y-m-d') : '') }}"
                       class="admin-form-control">
            </div>
            <div class="d-flex align-items-center gap-3 mb-3">
                <label class="admin-label mb-0">Offre active</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox"
                           name="is_active" value="1"
                           {{ old('is_active', $offre->is_active ?? true) ? 'checked' : '' }}>
                </div>
            </div>
            <button type="submit" class="btn-admin-rouge w-100">
                <i class="bi bi-check-lg"></i>
                {{ isset($offre) ? 'Mettre à jour' : "Créer l'offre" }}
            </button>
        </div>
    </div>
</div>