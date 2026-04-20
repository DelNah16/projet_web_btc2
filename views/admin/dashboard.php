<?php
/**
 * ADMIN DASHBOARD
 */
?>
<div class="row mb-4">
    <div class="col">
        <a href="<?php echo SITE_URL; ?>" class="btn btn-secondary">← Retour à l'accueil</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col">
        <h1>⚙️ Panneau d'administration</h1>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">👥 Utilisateurs</h5>
                <h3 class="display-4"><?php echo $stats['users']; ?></h3>
                <a href="<?php echo SITE_URL; ?>admin/users" class="btn btn-primary">Gérer</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">📰 Critiques</h5>
                <h3 class="display-4"><?php echo $stats['critiques']; ?></h3>
                <a href="<?php echo SITE_URL; ?>admin/critiques" class="btn btn-primary">Gérer</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">🏷️ Catégories</h5>
                <h3 class="display-4"><?php echo $stats['categories']; ?></h3>
                <a href="<?php echo SITE_URL; ?>admin/categories" class="btn btn-primary">Gérer</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col">
        <div class="alert alert-info">
            Utilisez les boutons ci-dessus pour gérer les utilisateurs et les critiques du site.
        </div>
    </div>
</div>
