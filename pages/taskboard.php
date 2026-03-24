<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>TaskProgram</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    
    <div class="card shadow p-4" style="width: 350px;">
        <h3 class="text-center mb-3">Login</h3>

        <form action="../controllers/usuarioController.php?action=login" method="POST">
            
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

            <div class="mb-3 text-center">
                <span>Não tem cadastro? </span>
                <a href="cadastro.php">Cadastre-se</a>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Entrar
                <?php if (isset($_GET['erro'])): ?>
                    <div class="alert alert-danger">
                        Email ou senha inválidos
                    </div>
                <?php endif; ?>
            </button>

        </form>
    </div>

</div>

</body>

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

</html>