<?php
/**
 * ADMIN - Gestion des critiques
 */
?>
<div class="row mb-4">
    <div class="col">
        <a href="<?php echo SITE_URL; ?>admin" class="btn btn-secondary">← Retour au panneau</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col">
        <h1>📰 Gestion des critiques</h1>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Note</th>
                <th>Catégories</th>
                <th>Épinglée</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($critiques as $critique): ?>
                <tr>
                    <td>
                        <a href="<?php echo SITE_URL; ?>critiques/detail/<?php echo $critique['id']; ?>" class="text-decoration-none">
                            <?php echo Helper::esc($critique['titre']); ?>
                        </a>
                    </td>
                    <td><?php echo Helper::esc($critique['pseudo']); ?></td>
                    <td>
                        <span class="badge bg-success">
                            <?php echo $critique['note']; ?>/10
                        </span>
                    </td>
                    <td>
                        <?php if ($critique['category_names']): ?>
                            <?php foreach (explode(',', $critique['category_names']) as $cat): ?>
                                <span class="badge bg-secondary"><?php echo Helper::esc(trim($cat)); ?></span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php echo $critique['is_pinned'] ? '📌 Oui' : 'Non'; ?>
                    </td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="critique_id" value="<?php echo $critique['id']; ?>">

                            <?php if ($critique['is_pinned']): ?>
                                <button type="submit" name="action" value="unpin" class="btn btn-sm btn-warning">Désépingler</button>
                            <?php else: ?>
                                <button type="submit" name="action" value="pin" class="btn btn-sm btn-info">Épingler</button>
                            <?php endif; ?>

                            <a href="<?php echo SITE_URL; ?>critiques/edit/<?php echo $critique['id']; ?>" class="btn btn-sm btn-primary">✏️ Modifier</a>
                            <button type="submit" name="action" value="delete" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($pagination['totalPages'] > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
                <li class="page-item <?php echo ($i === $pagination['page']) ? 'active' : ''; ?>">
                    <a class="page-link" href="<?php echo SITE_URL; ?>admin/critiques?page=<?php echo $i; ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>
