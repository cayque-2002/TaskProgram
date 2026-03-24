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
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

        <style>
            .kanban-column {
                min-height: 400px;
                background: #f8f9fa;
                border-radius: 10px;
                padding: 10px;
            }

            .task-card {
                cursor: grab;
            }
        </style>
    </head>

    <script>
        function allowDrop(ev) {
            ev.preventDefault();
        }

        function drag(ev) {
            ev.dataTransfer.setData("text", ev.target.id);
        }

        function drop(ev) {
            ev.preventDefault();

            const data = ev.dataTransfer.getData("text");
            const task = document.getElementById(data);
            const column = ev.currentTarget;

            column.appendChild(task);

            const taskId = data.replace('task-', '');
            const statusId = column.getAttribute('data-status');

            atualizarStatus(taskId, statusId);
        }

        function atualizarStatus(taskId, statusId) {

            fetch('../controllers/tarefasController.php?action=atualizarStatus', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${taskId}&statusid=${statusId}`
            });
        }

        function toggleTheme() {
            const body = document.body;
            const icon = document.getElementById("themeIcon");

            body.classList.toggle("bg-dark");
            body.classList.toggle("text-white");

            if (body.classList.contains("bg-dark")) {
                icon.classList.remove("bi-moon");
                icon.classList.add("bi-sun");
            } else {
                icon.classList.remove("bi-sun");
                icon.classList.add("bi-moon");
            }
        }

    </script>

    <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
    
            <!-- Nome do sistema -->
            <a class="navbar-brand fw-bold" href="#">
                TaskProgram
            </a>

            <div class="ms-auto d-flex align-items-center gap-3">

                <!-- Toggle tema -->
                <button class="btn btn-outline-light" onclick="toggleTheme()" title="Alternar tema">
                    <i id="themeIcon" class="bi bi-moon"></i>
                </button>

                <span class="text-white">
                    <?= $_SESSION['usuario']['nome'] ?>
                </span>

                <!-- Logout -->
                <a href="../controllers/usuarioController.php?action=logout" 
                class="btn btn-outline-danger" title="Sair">
                    <i class="bi bi-box-arrow-right"></i>
                </a>

            </div>

        </nav>

        <div class="container mt-5">
            <div class="container mt-4">
                <h3 class="mb-4">Task Board</h3>

                <div class="row">

                    <!-- TO DO -->
                    <div class="col-md-4">
                        <h5>To Do</h5>
                        <div class="kanban-column" data-status="1" ondrop="drop(event)" ondragover="allowDrop(event)">
                            <?php foreach ($todo as $tarefa): ?>
                                <div class="card mb-2 task-card" draggable="true" ondragstart="drag(event)" id="task-<?= $tarefa['id'] ?>">
                                    <div class="card-body">
                                        <strong><?= $tarefa['titulo'] ?></strong>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- DOING -->
                    <div class="col-md-4">
                        <h5>Doing</h5>
                        <div class="kanban-column" data-status="2" ondrop="drop(event)" ondragover="allowDrop(event)">
                            <?php foreach ($doing as $tarefa): ?>
                                <div class="card mb-2 task-card" draggable="true" ondragstart="drag(event)" id="task-<?= $tarefa['id'] ?>">
                                    <div class="card-body">
                                        <strong><?= $tarefa['titulo'] ?></strong>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- DONE -->
                    <div class="col-md-4">
                        <h5>Done</h5>
                        <div class="kanban-column" data-status="3" ondrop="drop(event)" ondragover="allowDrop(event)">
                            <?php foreach ($done as $tarefa): ?>
                                <div class="card mb-2 task-card" draggable="true" ondragstart="drag(event)" id="task-<?= $tarefa['id'] ?>">
                                    <div class="card-body">
                                        <strong><?= $tarefa['titulo'] ?></strong>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </body>
</html>