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
        .badge-status {
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container app-shell py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Minhas Tarefas</h1>
        </div>
        <a href="<?= base_url('tasks/create') ?>" class="btn btn-dark">
            Nova tarefa
        </a>
    </div>

    <div class="card task-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted">
                        <th scope="col">Título</th>
                        <th scope="col">Descrição</th>
                        <th scope="col">Status</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td class="fw-medium"><?= esc($task['title']) ?></td>
                            <td class="text-muted"><?= esc($task['description']) ?></td>
                            <td><span class="badge text-bg-secondary badge-status"><?= esc($task['status']) ?></span></td>
                            <td class="text-end">
                                <a href="<?= base_url('tasks/edit/' . $task['id']) ?>" class="btn btn-sm btn-outline-secondary me-2">
                                    Editar
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-delete-url="<?= base_url('tasks/delete/' . $task['id']) ?>"
                                        data-task-title="<?= esc($task['title']) ?>">
                                    Excluir
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content task-card">
            <div class="modal-header border-0">
                <h5 class="modal-title">Excluir tarefa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                Tem certeza que deseja excluir a tarefa <strong id="deleteModalTaskTitle"></strong>? Essa ação não pode ser desfeita.
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form id="deleteModalForm" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">Excluir</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('deleteModal').addEventListener('show.bs.modal', (e) => {
        var button = e.relatedTarget;
        document.getElementById('deleteModalTaskTitle').textContent = button.getAttribute('data-task-title');
        document.getElementById('deleteModalForm').action = button.getAttribute('data-delete-url');
    });
</script>
</body>
</html>
