<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/checkmark.png') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            font-family: "Montserrat", sans-serif;
        }
        .app-shell {
            max-width: 1000px;
        }
        .task-card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body>

<div class="container app-shell py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Editar Tarefa</h1>
            <p class="text-muted mb-0">Atualize os dados da tarefa.</p>
        </div>
        <a href="<?= base_url('tasks')?>" class="btn btn-outline-secondary">
            Voltar
        </a>
    </div>

    <div class="card task-card">
        <div class="card-body p-4">
            <form action="<?= base_url('tasks/update/' . $task['id'])?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="title" class="form-label">Título</label>
                    <input type="text" class="form-control" id="title" name="title" placeholder="Digite o título da tarefa" value="<?= esc($task['title'])?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Descrição</label>
                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Digite a descrição da tarefa" required><?= esc($task['description']) ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="pendente" <?= $task['status'] === 'pendente' ? 'selected' : '' ?>>
                            Pendente
                        </option>

                        <option value="em andamento" <?= $task['status'] === 'em andamento' ? 'selected' : '' ?>>
                            Em andamento
                        </option>

                        <option value="concluída" <?= $task['status'] === 'concluída' ? 'selected' : '' ?>>
                            Concluída
                        </option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('tasks')?>" class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-dark">Salvar</button>
                </div>
            </form>
        </div>
    </div>

</div>

</body>
</html>
