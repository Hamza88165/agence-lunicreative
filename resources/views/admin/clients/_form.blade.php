<div class="row g-4">
    <div class="col-md-8">
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-people text-danger"></i>Informations
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="admin-label">Nom du client *</label>
                    <input type="text" name="nom"
                           value="{{ old('nom', $client->nom ?? '') }}"
                           class="admin-form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="admin-label">Site web</label>
                    <input type="url" name="site_web"
                           value="{{ old('site_web', $client->site_web ?? '') }}"
                           class="admin-form-control"
                           placeholder="https://www.client.ma">
                </div>
                <div class="col-md-4">
                    <label class="admin-label">Ordre</label>
                    <input type="number" name="ordre" min="0"
                           value="{{ old('ordre', $client->ordre ?? 0) }}"
                           class="admin-form-control">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="d-flex align-items-center gap-3">
                        <label class="admin-label mb-0">Actif</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox"
                                   name="is_active" value="1"
                                   {{ old('is_active', $client->is_active ?? true)
                                      ? 'checked' : '' }}>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-image text-danger"></i>Logo *
            </div>
            @if(isset($client) && $client->logo)
                <img src="{{ asset('storage/'.$client->logo) }}"
                     class="d-block mx-auto mb-3"
                     style="height:70px; object-fit:contain;">
            @endif
            <input type="file" name="logo" accept="image/*"
                   class="admin-form-control"
                   {{ !isset($client) ? 'required' : '' }}>
            <div style="font-size:.75rem; color:var(--texte-doux); margin-top:.3rem;">
                PNG recommandé (fond transparent) — max 1 Mo
            </div>
            <button type="submit" class="btn-admin-rouge w-100 mt-3">
                <i class="bi bi-check-lg"></i>
                {{ isset($client) ? 'Mettre à jour' : 'Ajouter' }}
            </button>
        </div>
    </div>
</div>