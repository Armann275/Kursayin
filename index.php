<?php
require 'db.php';

// get all todos
$stmt = $pdo->query("SELECT * FROM todos ORDER BY created_at DESC");
$todos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Todo App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        form.add-todo {
            display: flex;
            flex-direction: column;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        form.add-todo input[type="text"],
        form.add-todo textarea {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
        }

        form.add-todo button {
            padding: 12px;
            background-color: #28a745;
            color: #fff;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        form.add-todo button:hover {
            background-color: #218838;
        }

        .todo-card {
            background-color: #fff;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .todo-info {
            max-width: 70%;
        }

        .todo-title {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 5px;
        }

        .todo-title.done {
            text-decoration: line-through;
            color: #888;
        }

        .todo-description {
            color: #555;
            white-space: pre-wrap;
        }

        .todo-actions form {
            display: inline-block;
            margin-left: 5px;
        }

        .todo-actions button {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.2s ease;
        }

        .todo-actions .done-btn {
            background-color: #007bff;
            color: #fff;
        }

        .todo-actions .done-btn:hover {
            background-color: #0069d9;
        }

        .todo-actions .delete-btn {
            background-color: #dc3545;
            color: #fff;
        }

        .todo-actions .delete-btn:hover {
            background-color: #c82333;
        }

    </style>
</head>
<body>

<h1>My To-Do List</h1>

<form class="add-todo" action="add.php" method="POST">
    <input type="text" name="title" placeholder="Task title" required>
    <textarea name="description" placeholder="Task description"></textarea>
    <button type="submit">Add Task</button>
</form>

<?php foreach ($todos as $todo): ?>
    <div class="todo-card">
        <div class="todo-info">
            <div class="todo-title <?= $todo['done'] ? 'done' : '' ?>">
                <?= htmlspecialchars($todo['title']) ?>
            </div>
            <div class="todo-description">
                <?= nl2br(htmlspecialchars($todo['description'])) ?>
            </div>
        </div>

        <div class="todo-actions">
            <form action="toggle.php" method="POST">
                <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                <button type="submit" class="done-btn"><?= $todo['done'] ? "Undo" : "Done" ?></button>
            </form>

            <form action="delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?');">
                <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                <button type="submit" class="delete-btn">Delete</button>
            </form>
        </div>
    </div>
<?php endforeach; ?>

</body>
</html>
