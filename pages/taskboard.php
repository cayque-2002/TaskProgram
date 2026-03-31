<?php
include_once __DIR__ . '/../config/auth.php';

$todo = [];
$doing = [];
$done = [];

foreach ($tarefas as $tarefa) {
    if ($tarefa['statusid'] == 1) $todo[] = $tarefa;
    if ($tarefa['statusid'] == 2) $doing[] = $tarefa;
    if ($tarefa['statusid'] == 3) $done[] = $tarefa;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Task Board - TaskProgram</title>
  <link rel="stylesheet" href="../public/css/styles.css">
</head>
<body>
  <div class="app-shell">
    <div class="topbar">
      <div class="logo">TaskProgram</div>

      <div class="topbar-actions">
        <a href="/TaskProgram/pages/cadastro.php" class="btn btn-secondary btn-inline">Novo usuário</a>
        <a href="/TaskProgram/controllers/usuarioController.php?action=logout" class="btn btn-primary btn-inline">Sair</a>
      </div>
    </div>

    <div class="board-title">
      <h2>Task Board</h2>
      <p>Organize suas tarefas de forma simples, visual e produtiva.</p>
    </div>

    <div class="board-grid">
      <div class="board-column">
        <h3>To Do</h3>

        <div class="task-card">
          <h4>Criar tela de login</h4>
          <p>Montar layout da autenticação e validar fluxo inicial.</p>
          <div class="task-meta">
            <span class="badge badge-todo">To Do</span>
            <span class="task-date">Hoje</span>
          </div>
        </div>
      </div>

      <div class="board-column">
        <h3>Doing</h3>

        <div class="task-card">
          <h4>Melhorar UX do sistema</h4>
          <p>Aplicar uma identidade visual mais moderna nas páginas principais.</p>
          <div class="task-meta">
            <span class="badge badge-doing">Doing</span>
            <span class="task-date">Em andamento</span>
          </div>
        </div>
      </div>

      <div class="board-column">
        <h3>Done</h3>

        <div class="task-card">
          <h4>Estruturar projeto</h4>
          <p>Separação por camadas e organização inicial concluídas.</p>
          <div class="task-meta">
            <span class="badge badge-done">Done</span>
            <span class="task-date">Concluído</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>