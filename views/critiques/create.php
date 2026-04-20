<?php
/**
 * Formulaire CRÉATION critique
 */
?>
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="mb-3">
            <a href="<?php echo SITE_URL; ?>" class="btn btn-secondary">← Retour à l'accueil</a>
        </div>

        <h1>✍️ Écrire une critique</h1>

        <form method="POST" class="mt-4">
            <div class="mb-3">
                <label for="titre" class="form-label">Titre de la critique</label>
                <input type="text" name="titre" id="titre" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="note" class="form-label">Votre note (0-10)</label>
                    <input type="number" name="note" id="note" class="form-control" min="0" max="10" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="categories" class="form-label">Catégories</label>
                    <select name="categories[]" id="categories" class="form-select" multiple required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id_categorie']; ?>">
                                <?php echo Helper::esc($cat['nom']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Ctrl+Clic pour sélectionner plusieurs</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="contenu" class="form-label">Votre critique</label>
                <textarea name="contenu" id="contenu" class="form-control" rows="10" required></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">📤 Publier</button>
                <a href="<?php echo SITE_URL; ?>" class="btn btn-secondary btn-lg">Annuler</a>
            </div>
        </form>
    </div>
</div>
