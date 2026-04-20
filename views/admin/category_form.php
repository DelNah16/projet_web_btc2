<?php
/**
 * Formulaire CRÉATION/MODIFICATION catégorie
 */
$isEdit = isset($category);
?>
<div class="row">
    <div class="col-lg-6 mx-auto">
        <div class="mb-3">
            <a href="<?php echo SITE_URL; ?>admin/categories" class="btn btn-secondary">← Retour aux catégories</a>
        </div>

        <h1><?php echo $isEdit ? '✏️ Modifier' : '➕ Créer'; ?> une catégorie</h1>

        <form method="POST" class="mt-4">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom de la catégorie</label>
                <input type="text" name="nom" id="nom" class="form-control" 
                       value="<?php echo $isEdit ? Helper::esc($category['nom']) : ''; ?>" 
                       required maxlength="100">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <?php echo $isEdit ? '✅ Enregistrer' : '✅ Créer'; ?>
                </button>
                <a href="<?php echo SITE_URL; ?>admin/categories" class="btn btn-secondary btn-lg">Annuler</a>
            </div>
        </form>
    </div>
</div>
