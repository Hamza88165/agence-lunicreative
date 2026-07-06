<div class="row g-4">
    <div class="col-md-8">
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-pencil-square text-danger"></i>
                Informations
            </div>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="admin-label">Titre *</label>
                    <input type="text" name="titre"
                           value="{{ old('titre', $realisation->titre ?? '') }}"
                           class="admin-form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="admin-label">Catégorie *</label>
                    <select name="categorie" class="admin-form-control" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}"
                                {{ old('categorie', $realisation->categorie ?? '') === $cat
                                   ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="admin-label">URL du client</label>
                    <input type="text" name="url_client"
                           value="{{ old('url_client', $realisation->url_client ?? '') }}"
                           class="admin-form-control"
                           placeholder="www.exemple.ma">
                </div>
                <div class="col-12">
                    <label class="admin-label">Description (optionnel)</label>
                    <textarea name="description" rows="3"
                              class="admin-form-control">{{ old('description', $realisation->description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="admin-card mb-4">
            <div class="admin-card-title">
                <i class="bi bi-toggle-on text-danger"></i>
                Publication
            </div>
            <div class="d-flex align-items-center justify-content-between mb-3">
                <label class="admin-label mb-0">Actif</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox"
                           name="is_active" value="1"
                           {{ old('is_active', $realisation->is_active ?? true) ? 'checked' : '' }}>
                </div>
            </div>
            <div class="mb-3">
                <label class="admin-label">Ordre</label>
                <input type="number" name="ordre" min="0"
                       value="{{ old('ordre', $realisation->ordre ?? 0) }}"
                       class="admin-form-control">
            </div>
            <button type="submit" class="btn-admin-rouge w-100">
                <i class="bi bi-check-lg"></i>
                {{ isset($realisation) ? 'Mettre à jour' : 'Ajouter' }}
            </button>
        </div>

        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-image text-danger"></i>
                Image *
            </div>
            @if(isset($realisation) && $realisation->image)
                <img src="{{ $realisation->image_url }}"
                     alt="{{ $realisation->titre }}"
                     class="w-100 rounded mb-3"
                     style="object-fit:cover; max-height:180px; background:var(--bg-card);"
                     onerror="this.onerror=null; this.src='{{ asset(\App\Models\Realisation::IMAGE_PLACEHOLDER) }}';">
            @endif
            <input type="file" name="image" accept="image/*"
                   class="admin-form-control"
                   {{ !isset($realisation) ? 'required' : '' }}>
            <div style="font-size:.75rem; color:var(--texte-doux); margin-top:.3rem;">
                JPG, PNG, WebP — max 3 Mo
            </div>
        </div>
    </div>
</div>