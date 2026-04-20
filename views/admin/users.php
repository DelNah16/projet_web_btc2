<?php
/**
 * ADMIN - Gestion des utilisateurs
 */
?>
<div class="row mb-4">
    <div class="col">
        <a href="<?php echo SITE_URL; ?>admin" class="btn btn-secondary">← Retour au panneau</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col">
        <h1>👥 Gestion des utilisateurs</h1>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>Pseudo</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Inscrit</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo Helper::esc($user['pseudo']); ?></td>
                    <td><?php echo Helper::esc($user['email']); ?></td>
                    <td><?php echo Helper::getRoleText($user['role']); ?></td>
                    <td><?php echo Helper::formatDate($user['created_at']); ?></td>
                    <td>
                        <?php echo $user['is_active'] ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-danger">Inactif</span>'; ?>
                    </td>
                    <td>
                        <?php if ($user['id'] != AuthService::getUserId()): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <input type="hidden" name="action" value="change_role">
                                <select name="role" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                    <?php foreach (ROLES as $roleKey => $roleName): ?>
                                        <option value="<?php echo $roleKey; ?>" <?php echo ($user['role'] == $roleKey) ? 'selected' : ''; ?>>
                                            <?php echo $roleName; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>

                            <?php if ($user['is_active']): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <input type="hidden" name="action" value="deactivate">
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Désactiver cet utilisateur ?')">Désactiver</button>
                                </form>
                            <?php else: ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <input type="hidden" name="action" value="activate">
                                    <button class="btn btn-sm btn-success">Activer</button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">(vous)</span>
                        <?php endif; ?>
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
                    <a class="page-link" href="<?php echo SITE_URL; ?>admin/users?page=<?php echo $i; ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>
