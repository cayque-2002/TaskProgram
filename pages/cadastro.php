<?php

include_once __DIR__ . '/../services/perfilService.php';
include_once __DIR__ . '/../services/usuarioService.php';

$perfilService = new PerfilService();
$perfis = $perfilService->listarPerfis();

$sucesso = $_GET['sucesso'] ?? null;
$erro = $_GET['erro'] ?? null;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro - TaskProgram</title>
  <link rel="stylesheet" href="../public/css/styles.css">
</head>
<body>
  <div class="page-center">
    <div class="auth-card">
      <div class="brand">
        <h1>TaskProgram</h1>
        <p>Crie sua conta para começar a usar o sistema</p>
      </div>

      <form method="POST" action="/TaskProgram/controllers/usuarioController.php?action=criar">
        <div class="form-group">
          <label for="nome">Nome</label>
          <input class="form-control" type="text" id="nome" name="nome" placeholder="Seu nome completo" required>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input class="form-control" type="email" id="email" name="email" placeholder="seuemail@exemplo.com" required>
        </div>

        <div class="form-group">
          <label for="senha">Senha</label>
          <input class="form-control" type="password" id="senha" name="senha" placeholder="Crie uma senha" required>
        </div>

        <div class="form-group">
          <label for="perfilid">Perfil</label>
          <select id="perfilid" name="perfilid" required>
            <option value="">Selecione...</option>
            <?php foreach ($perfis as $perfil) : ?>
              <option value="<?= htmlspecialchars($perfil['id']) ?>">
                <?= htmlspecialchars($perfil['descricao']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="btn btn-primary">Cadastrar</button>

        <div class="form-footer">
          Já tem conta? <a href="/TaskProgram/pages/login.php">Entrar</a>
        </div>

        <?php if (!empty($sucesso)) : ?>
          <div class="alert alert-success">
            Usuário cadastrado com sucesso!
          </div>
        <?php endif; ?>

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