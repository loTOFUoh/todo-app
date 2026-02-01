<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List (Test Task)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .task-card { transition: all 0.2s; }
        .task-card:hover { transform: translateY(-2px); box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <h1 class="mb-4 text-center">Менеджер задач (API Client)</h1>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Новая задача</h5>
            <form id="createTaskForm" class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" id="title" placeholder="Название задачи" required>
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control" id="description" placeholder="Описание">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Добавить</button>
                </div>
            </form>
        </div>
    </div>

    <div id="taskList" class="row">
    </div>
</div>

<script>
    const API_URL = '/api/tasks';

    // Загрузка задач
    async function loadTasks() {
        const res = await fetch(API_URL);
        const tasks = await res.json();
        const container = document.getElementById('taskList');
        container.innerHTML = '';

        tasks.forEach(task => {
            const statusBadge = task.status === 'done' ? 'bg-success' : (task.status === 'in_progress' ? 'bg-warning' : 'bg-secondary');

            container.innerHTML += `
                <div class="col-12 mb-3">
                    <div class="card task-card">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title ${task.status === 'done' ? 'text-decoration-line-through text-muted' : ''}">${task.title}</h5>
                                <p class="card-text text-muted small mb-1">${task.description || 'Нет описания'}</p>
                                <span class="badge ${statusBadge}">${task.status}</span>
                            </div>
                            <div class="btn-group">
                                <button onclick="updateStatus(${task.id}, 'done')" class="btn btn-sm btn-outline-success">✔</button>
                                <button onclick="deleteTask(${task.id})" class="btn btn-sm btn-outline-danger">✕</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
    }

    // Создание задачи
    document.getElementById('createTaskForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const title = document.getElementById('title').value;
        const description = document.getElementById('description').value;

        await fetch(API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ title, description, status: 'pending' })
        });

        document.getElementById('createTaskForm').reset();
        loadTasks();
    });

    // Удаление
    async function deleteTask(id) {
        if(confirm('Удалить задачу?')) {
            await fetch(`${API_URL}/${id}`, { method: 'DELETE' });
            loadTasks();
        }
    }

    // Обновление статуса
    async function updateStatus(id, status) {
        await fetch(`${API_URL}/${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ status })
        });
        loadTasks();
    }

    loadTasks();
</script>
</body>
</html>
