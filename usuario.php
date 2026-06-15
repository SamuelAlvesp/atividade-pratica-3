<?php
$titulo = 'Buscar pessoas';
require_once 'layout/header.php';
require_once 'layout/sidebar.php';
?>

<div class="col">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4 mb-4">
                    <form method="GET" action="index.php">
                        <input type="hidden" name="rota" value="buscar_usuarios">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Nome ou username" value="<?= htmlspecialchars($termo) ?>" required>
                            <button class="btn btn-red" type="submit">Buscar</button>
                        </div>
                    </form>
                </div>

                <?php if ($termo !== ''): ?>
                    <?php if (mysqli_num_rows($resultados) === 0): ?>
                        <div class="card p-4 text-center text-muted">Nenhum usuário encontrado.</div>
                    <?php else: ?>
                        <?php while ($user = mysqli_fetch_assoc($resultados)): ?>
                            <div class="usuario-card">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="assets/uploads/<?= !empty($user['foto']) ? htmlspecialchars($user['foto']) : 'padrao.png' ?>" class="avatar" style="width:45px; height:45px;">
                                    <div>
                                        <div class="fw-bold"><?= htmlspecialchars($user['nome']) ?></div>
                                        <small class="text-muted">@<?= htmlspecialchars($user['username']) ?></small>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="index.php?rota=usuario&id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-red">Ver</a>
                                    <?php if (isset($user['ja_segue']) && $user['ja_segue']): ?>
                                        <button class="btn btn-sm btn-red btn-seguir" data-usuario="<?= $user['id'] ?>">Seguindo</button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-red btn-seguir" data-usuario="<?= $user['id'] ?>">Seguir</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>