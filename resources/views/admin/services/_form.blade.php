<div class="row g-4">

    <div class="col-md-8">
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-pencil-square text-danger"></i>
                Informations
            </div>

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="admin-label">Nom du service *</label>
                    <input type="text" name="nom"
                           value="{{ old('nom', $service->nom ?? '') }}"
                           class="admin-form-control" required>
                    @error('nom')
                        <div style="color:#EF4444; font-size:.8rem; margin-top:.3rem;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="admin-label">Icône Bootstrap Icons</label>
                    <input type="text" name="icone"
                           value="{{ old('icone', $service->icone ?? '') }}"
                           class="admin-form-control"
                           placeholder="bi-globe">
                    <div style="font-size:.75rem; color:var(--texte-doux); margin-top:.3rem;">
                        Ex: bi-globe, bi-palette, bi-printer
                    </div>
                </div>

                <div class="col-12">
                    <label class="admin-label">Description courte * (max 255 car.)</label>
                    <textarea name="description_courte" rows="2"
                              class="admin-form-control"
                              required>{{ old('description_courte', $service->description_courte ?? '') }}</textarea>
                    @error('description_courte')
                        <div style="color:#EF4444; font-size:.8rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="admin-label">Description complète *</label>
                    <textarea name="description" rows="5"
                              class="admin-form-control"
                              required>{{ old('description', $service->description ?? '') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="admin-label">Texte long (page détail)</label>
                    <textarea name="texte_long" rows="4"
                              class="admin-form-control">{{ old('texte_long', $service->texte_long ?? '') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="admin-label">
                        Liste des prestations
                        <span style="font-weight:400; color:var(--texte-doux);">
                            (une prestation par ligne)
                        </span>
                    </label>
                    <textarea name="liste_prestations" rows="5"
                              class="admin-form-control"
                              placeholder="Création de sites vitrine&#10;Sites e-commerce&#10;Référencement SEO...">{{ old('liste_prestations',
                        isset($service) && $service->liste_prestations
                            ? implode("\n", $service->liste_prestations)
                            : '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- SEO --}}
        <div class="admin-card mt-4">
            <div class="admin-card-title">
                <i class="bi bi-search text-danger"></i>
                SEO — Page détail
            </div>
            <div class="row g-3">
                <div class="col-12">
                    <label class="admin-label">Meta Title</label>
                    <input type="text" name="meta_title"
                           value="{{ old('meta_title', $service->meta_title ?? '') }}"
                           class="admin-form-control">
                </div>
                <div class="col-12">
                    <label class="admin-label">Meta Description</label>
                    <textarea name="meta_description" rows="2"
                              class="admin-form-control">{{ old('meta_description', $service->meta_description ?? '') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="admin-label">H1</label>
                    <input type="text" name="h1"
                           value="{{ old('h1', $service->h1 ?? '') }}"
                           class="admin-form-control">
                </div>
                <div class="col-md-6">
                    <label class="admin-label">H2</label>
                    <input type="text" name="h2"
                           value="{{ old('h2', $service->h2 ?? '') }}"
                           class="admin-form-control">
                </div>
            </div>
        </div>
    </div>

    {{-- Sidebar droite --}}
    <div class="col-md-4">

        {{-- Publication --}}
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
                           {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                </div>
            </div>
            <div class="mb-3">
                <label class="admin-label">Ordre d'affichage</label>
                <input type="number" name="ordre" min="0"
                       value="{{ old('ordre', $service->ordre ?? 0) }}"
                       class="admin-form-control">
            </div>
            <button type="submit" class="btn-admin-rouge w-100">
                <i class="bi bi-check-lg"></i>
                {{ isset($service) ? 'Mettre à jour' : 'Créer le service' }}
            </button>
        </div>

        {{-- Image cover --}}
        <div class="admin-card mb-4">
            <div class="admin-card-title">
                <i class="bi bi-image text-danger"></i>
                Image principale
            </div>
            @if(isset($service) && $service->image)
                <img src="{{ asset('storage/'.$service->image) }}"
                     class="w-100 rounded mb-3"
                     style="object-fit:cover; max-height:160px;">
            @endif
            <input type="file" name="image" accept="image/*"
                   class="admin-form-control">
            <div style="font-size:.75rem; color:var(--texte-doux); margin-top:.3rem;">
                JPG, PNG — max 2 Mo
            </div>
        </div>

        {{-- Thumbnail --}}
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-image text-danger"></i>
                Thumbnail (sidebar)
            </div>
            @if(isset($service) && $service->image_thumbnail)
                <img src="{{ asset('storage/'.$service->image_thumbnail) }}"
                     class="w-100 rounded mb-3"
                     style="object-fit:cover; max-height:100px;">
            @endif
            <input type="file" name="image_thumbnail" accept="image/*"
                   class="admin-form-control">
        </div>

    </div>
</div>