<?php
/**
 * DASHBOARD CRITIQUE
 */
?>
<div class="row mb-4">
    <div class="col">
        <a href="<?php echo SITE_URL; ?>" class="btn btn-secondary">← Retour à l'accueil</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col">
        <h1>📊 Tableau de bord</h1>
        <p class="text-muted">Gérez vos critiques</p>
    </div>
    <div class="col-auto">
        <a href="<?php echo SITE_URL; ?>critiques/create" class="btn btn-primary btn-lg">✍️ Écrire une critique</a>
    </div>
</div>

<?php if (empty($critiques)): ?>
    <div class="alert alert-info">
        Vous n'avez pas encore écrit de critique.
        <a href="<?php echo SITE_URL; ?>critiques/create">Commencez maintenant !</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Titre</th>
                    <th>Note</th>
                    <th>Likes</th>
                    <th>Date</th>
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
                        <td>
                            <span class="badge bg-success">
                                <?php echo Helper::renderStars($critique['note']); ?>
                            </span>
                        </td>
                        <td>❤️ <?php echo $critique['likes_count']; ?></td>
                        <td><?php echo Helper::timeAgo($critique['created_at']); ?></td>
                        <td>
                            <a href="<?php echo SITE_URL; ?>critiques/edit/<?php echo $critique['id']; ?>" class="btn btn-sm btn-warning">✏️</a>
                            <a href="<?php echo SITE_URL; ?>critiques/delete/<?php echo $critique['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer ?')">🗑️</a>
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
                        <a class="page-link" href="<?php echo SITE_URL; ?>dashboard?page=<?php echo $i; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>
