<?php

include_once __DIR__ . '/../services/perfilService.php';
include_once __DIR__ . '/../services/usuarioService.php';

$perfilService = new PerfilService();
$perfis = $perfilService->listarPerfis();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>TaskProgram</title>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    
    <div class="card shadow p-4" style="width: 350px;">
        <h3 class="text-center mb-3">Cadastro</h3>

        <form action="../controllers/usuarioController.php?action=login" method="POST">
            
            <div class="mb-3">
                <label>Nome</label>
                <input type="nome" name="nome" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

             <div class="mb-3">
                <label>Senha</label>

                <div class="input-group">
                    <input type="password" name="senha" id="senha" class="form-control" required>

                    <button type="button" class="btn btn-outline-secondary" onclick="toggleSenha()">
                        <i id="iconSenha" class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            
            <div class="mb-3">
                <label>Perfil</label>
                <select name="perfilid" class="form-select" required>
                    <option value="">Selecione...</option>

                    <?php foreach ($perfis as $perfil): ?>
                        <option value="<?= $perfil['id'] ?>">
                            <?= $perfil['descricao'] ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Botão -->
            <button type="submit" class="btn btn-success w-100">
                Cadastrar
            </button>

            <!-- Link login -->
            <div class="mt-3 text-center">
                <span>Já tem conta? </span>
                <a href="login.php">Entrar</a>
            </div>

        </form>
    </div>

</div>


<!-- Toast -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">

    <?php if (isset($_GET['sucesso'])): ?>
        <div class="toast align-items-center text-bg-success border-0 show">
            <div class="d-flex">
                <div class="toast-body">
                    ✅ Usuário cadastrado com sucesso!
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['erro'])): ?>
        <div class="toast align-items-center text-bg-danger border-0 show">
            <div class="d-flex">
                <div class="toast-body">
                    ❌ <?= $_GET['erro'] ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>

</body>
</html>

<script>
setTimeout(() => {
    const toasts = document.querySelectorAll('.toast');
    toasts.forEach(t => t.remove());
}, 3000);
</script>

<script>
function toggleSenha() {
    const input = document.getElementById("senha");
    const icon = document.getElementById("iconSenha");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}
</script>

  id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfilid BIGINT NOT NULL,