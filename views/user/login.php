<?php
/**
 * Formulaire CONNEXION
 */
?>
<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="mb-3">
            <a href="<?php echo SITE_URL; ?>" class="btn btn-secondary">← Retour à l'accueil</a>
        </div>

        <div class="card shadow-lg">
            <div class="card-body p-5">
                <h2 class="card-title text-center mb-4">🔐 Connexion</h2>

                <form method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-lg">Se connecter</button>
                </form>

                <p class="text-center mt-3">
                    Pas encore inscrit ? <a href="<?php echo SITE_URL; ?>auth/register">Créer un compte</a>
                </p>

                <hr>

                <div class="alert alert-info">
                    <strong>Comptes de test:</strong><br>
                    Admin: admin@example.com / password123<br>
                    AlexCritique: alex@example.com / password456<br>
                    JeanUser: jean@example.com / password789
                </div>
            </div>
        </div>
    </div>
</div>
