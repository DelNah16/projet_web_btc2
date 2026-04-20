<?php
/**
 * Page DÉTAIL d'une critique
 */
?>
<div class="row">
    <div class="col-lg-8">
        <div class="mb-3">
            <a href="<?php echo SITE_URL; ?>" class="btn btn-secondary">← Retour aux critiques</a>
        </div>

        <article class="critique-article mb-4">
            <?php if ($critique['is_pinned']): ?>
                <div class="alert alert-warning">
                    📌 Cette critique est épinglée
                </div>
            <?php endif; ?>

            <h1><?php echo Helper::esc($critique['titre']); ?></h1>

            <div class="meta mb-3 pb-3 border-bottom">
                <strong><?php echo Helper::esc($critique['pseudo']); ?></strong>
                <span class="text-muted">•</span>
                <span class="text-muted"><?php echo Helper::formatDate($critique['created_at']); ?></span>

                <?php if (Helper::isOwner($critique['user_id'])): ?>
                    <div class="float-end">
                        <a href="<?php echo SITE_URL; ?>critiques/edit/<?php echo $critique['id']; ?>" class="btn btn-sm btn-warning">✏️ Modifier</a>
                        <a href="<?php echo SITE_URL; ?>critiques/delete/<?php echo $critique['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Rating -->
            <div class="mb-3">
                <h5>Note:</h5>
                <p class="fs-5">
                    <?php echo Helper::renderStars($critique['note']); ?>
                </p>
            </div>

            <!-- Catégories -->
            <?php if ($critique['category_names']): ?>
                <div class="mb-3">
                    <h5>Catégories:</h5>
                    <?php foreach (explode(',', $critique['category_names']) as $cat): ?>
                        <span class="badge bg-secondary me-1"><?php echo Helper::esc(trim($cat)); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Contenu -->
            <div class="critique-content my-4">
                <p><?php echo nl2br(Helper::esc($critique['contenu'])); ?></p>
            </div>

            <!-- Actions -->
            <div class="actions my-4 pb-4 border-bottom">
                <button class="btn btn-lg btn-outline-danger like-btn" 
                        data-critique-id="<?php echo $critique['id']; ?>"
                        data-liked="<?php echo ($isLiked ? 'true' : 'false'); ?>"
                        onclick="toggleLike(event)">
                    <span class="like-icon"><?php echo ($isLiked ? '❤️' : '🤍'); ?></span>
                    <span class="like-count"><?php echo $critique['likes_count']; ?></span>
                </button>

                <?php if (!AuthService::isLogged()): ?>
                    <small class="text-muted ms-2">
                        <a href="<?php echo SITE_URL; ?>auth/login?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>">Connectez-vous</a> pour liker
                    </small>
                <?php endif; ?>
            </div>
        </article>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">À propos</h5>
                <p>
                    <strong>Critiqué par:</strong><br>
                    <?php echo Helper::esc($critique['pseudo']); ?>
                </p>
                <p>
                    <strong>Publié le:</strong><br>
                    <?php echo Helper::formatDate($critique['created_at']); ?>
                </p>
                <?php if ($critique['updated_at'] !== $critique['created_at']): ?>
                    <p>
                        <strong>Modifié le:</strong><br>
                        <?php echo Helper::formatDate($critique['updated_at']); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo SITE_URL; ?>public/js/like.js"></script>
