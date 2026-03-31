<?php
$erro = $_GET['erro'] ?? null;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - TaskProgram</title>
  <link rel="stylesheet" href="../public/css/styles.css">
</head>
<body>
  <div class="page-center">
    <div class="auth-card">
      <div class="brand">
        <h1>TaskProgram</h1>
        <p>Acesse sua conta para gerenciar suas tarefas</p>
      </div>

      <form method="POST" action="/TaskProgram/controllers/usuarioController.php?action=login">
        <div class="form-group">
          <label for="email">Email</label>
          <input class="form-control" type="email" id="email" name="email" placeholder="seuemail@exemplo.com" required>
        </div>

        <div class="form-group">
          <label for="senha">Senha</label>
          <input class="form-control" type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
        </div>

        <button type="submit" class="btn btn-primary">Entrar</button>

        <div class="form-footer">
          Não tem cadastro? <a href="/TaskProgram/pages/cadastro.php">Cadastre-se</a>
        </div>

        <?php if (!empty($erro)) : ?>
          <div class="alert alert-error">
            <?= htmlspecialchars($erro) ?>
          </div>
        <?php endif; ?>
      </form>
    </div>
  </div>
</body>
</html>