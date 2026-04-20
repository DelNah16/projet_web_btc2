<?php
/**
 * Formulaire MODIFICATION critique
 */
?>
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="mb-3">
            <a href="<?php echo SITE_URL; ?>critiques/detail/<?php echo $critique['id']; ?>" class="btn btn-secondary">← Retour à la critique</a>
        </div>

        <h1>✏️ Modifier la critique</h1>

        <form method="POST" class="mt-4">
            <div class="mb-3">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" name="titre" id="titre" class="form-control" value="<?php echo Helper::esc($critique['titre']); ?>" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="note" class="form-label">Note (0-10)</label>
                    <input type="number" name="note" id="note" class="form-control" min="0" max="10" value="<?php echo $critique['note']; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="categories" class="form-label">Catégories</label>
                    <select name="categories[]" id="categories" class="form-select" multiple required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id_categorie']; ?>" <?php echo in_array($cat['id_categorie'], $selectedCategories) ? 'selected' : ''; ?>>
                                <?php echo Helper::esc($cat['nom']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="contenu" class="form-label">Contenu</label>
                <textarea name="contenu" id="contenu" class="form-control" rows="10" required><?php echo Helper::esc($critique['contenu']); ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">✅ Enregistrer les modifications</button>
                <a href="<?php echo SITE_URL; ?>critiques/detail/<?php echo $critique['id']; ?>" class="btn btn-secondary btn-lg">Annuler</a>
            </div>
        </form>
    </div>
</div>
