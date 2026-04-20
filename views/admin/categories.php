<?php
/**
 * ADMIN - Gestion des catégories
 */
?>
<div class="row mb-4">
    <div class="col">
        <a href="<?php echo SITE_URL; ?>admin" class="btn btn-secondary">← Retour au panneau</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col">
        <h1>🏷️ Gestion des catégories</h1>
    </div>
    <div class="col-auto">
        <a href="<?php echo SITE_URL; ?>admin/categories/create" class="btn btn-primary">+ Ajouter une catégorie</a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Nombre de critiques</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?php echo Helper::esc($cat['nom']); ?></td>
                    <td><span class="badge bg-info"><?php echo $cat['count']; ?></span></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="category_id" value="<?php echo $cat['id_categorie']; ?>">
                            <a href="<?php echo SITE_URL; ?>admin/categories/edit/<?php echo $cat['id_categorie']; ?>" class="btn btn-sm btn-warning">✏️ Modifier</a>
                            <button type="submit" name="action" value="delete" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (empty($categories)): ?>
    <div class="alert alert-info mt-3">
        Aucune catégorie trouvée. <a href="<?php echo SITE_URL; ?>admin/categories/create">Créer une nouvelle catégorie</a>
    </div>
<?php endif; ?>
