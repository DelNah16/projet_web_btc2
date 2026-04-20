<?php
/**
 * Formulaire INSCRIPTION
 */
?>
<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="mb-3">
            <a href="<?php echo SITE_URL; ?>" class="btn btn-secondary">← Retour à l'accueil</a>
        </div>

        <div class="card shadow-lg">
            <div class="card-body p-5">
                <h2 class="card-title text-center mb-4">📝 Inscription</h2>

                <form method="POST">
                    <div class="mb-3">
                        <label for="pseudo" class="form-label">Pseudo</label>
                        <input type="text" name="pseudo" id="pseudo" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirm" class="form-label">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirm" id="password_confirm" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-lg">S'inscrire</button>
                </form>

                <p class="text-center mt-3">
                    Déjà inscrit ? <a href="<?php echo SITE_URL; ?>auth/login">Se connecter</a>
                </p>
            </div>
        </div>
    </div>
</div>
