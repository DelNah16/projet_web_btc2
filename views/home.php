<?php
/**
 * HOME - Listing des critiques
 */
?>
<div class="row mb-4">
    <div class="col">
        <h1>🎬 Critiques de Films</h1>
        <p class="text-muted">Découvrez les critiques les plus récentes</p>
    </div>
</div>

<?php if (empty($critiques)): ?>
    <div class="alert alert-info">
        Aucune critique disponible pour le moment.
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($critiques as $critique): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm critique-card">
                    <?php if ($critique['is_pinned']): ?>
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-warning text-dark">📌 Épinglée</span>
                        </div>
                    <?php endif; ?>

                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="<?php echo SITE_URL; ?>critiques/detail/<?php echo $critique['id']; ?>" class="text-decoration-none">
                                <?php echo Helper::esc($critique['titre']); ?>
                            </a>
                        </h5>

                        <p class="card-text text-muted small">
                            Par <strong><?php echo Helper::esc($critique['pseudo']); ?></strong>
                            <br>
                            <?php echo Helper::timeAgo($critique['created_at']); ?>
                        </p>

                        <p class="card-text mb-2">
                            <?php echo Helper::esc(substr($critique['contenu'], 0, 100)); ?>...
                        </p>

                        <!-- Rating -->
                        <div class="mb-2">
                            <span class="badge bg-success">
                                <?php echo Helper::renderStars($critique['note']); ?>
                            </span>
                        </div>

                        <!-- Catégories -->
                        <?php if ($critique['category_names']): ?>
                            <div class="mb-2">
                                <?php foreach (explode(',', $critique['category_names']) as $cat): ?>
                                    <span class="badge bg-secondary"><?php echo Helper::esc(trim($cat)); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <small class="text-muted">
                            ❤️ <?php echo $critique['likes_count']; ?> likes
                        </small>
                    </div>

                    <div class="card-footer bg-transparent">
                        <a href="<?php echo SITE_URL; ?>critiques/detail/<?php echo $critique['id']; ?>" class="btn btn-sm btn-primary w-100">
                            Lire la critique
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($pagination['totalPages'] > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
                    <li class="page-item <?php echo ($i === $pagination['page']) ? 'active' : ''; ?>">
                        <a class="page-link" href="<?php echo SITE_URL; ?>?page=<?php echo $i; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<style>
.critique-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.critique-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.2) !important;
}
</style>
