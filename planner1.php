<?php // SDatabase connection $host = "localhost"; $user = "root"; $pass = ""; $dbname = "study_planner"; $conn = new mysqli($host, $user, $pass, $dbname); // Check connection if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); } // --- Add Task --- if (isset($_POST['add_task'])) { $subject = $conn->real_escape_string($_POST['subject']); $task = $conn->real_escape_string($_POST['task']); $due_date = $conn->real_escape_string($_POST['due_date']); $sql = "INSERT INTO tasks (subject, task, due_date, status) VALUES ('$subject', '$task', '$due_date', 'Pending')"; $conn->query($sql); header("Location: index.php"); exit; } // --- Delete Task --- if (isset($_GET['delete'])) { $id = intval($_GET['delete']); $conn->query("DELETE FROM tasks WHERE id=$id"); header("Location: index.php"); exit; } // --- Update Task --- if (isset($_POST['update_task'])) { $id = intval($_POST['id']); $subject = $conn->real_escape_string($_POST['subject']); $task = $conn->real_escape_string($_POST['task']); $due_date = $conn->real_escape_string($_POST['due_date']); $status = $conn->real_escape_string($_POST['status']); $conn->query("UPDATE tasks SET subject='$subject', task='$task', due_date='$due_date', status='$status' WHERE id=$id"); header("Location: index.php"); exit; } // --- Mark as Completed --- if (isset($_GET['complete'])) { $id = intval($_GET['complete']); $conn->query("UPDATE tasks SET status='Completed' WHERE id=$id"); header("Location: index.php"); exit; } // --- Fetch tasks --- $tasks = $conn->query("SELECT * FROM tasks ORDER BY due_date ASC"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Study Planner</title>
    <style>
        body {
            background-color: #b60bd8ff;
            font-family: Arial, sans-serif;
            color: white;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            background: #0d6e7aff;
            padding: 30px;
            border-radius: 15px;
            width: 500px;
            box-shadow: 0 0 20px rgba(138, 43, 226, 0.6);
        }

        h1 {
            text-align: center;
            background: linear-gradient(to right, #eb140cff, #df1f06ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            background: #2a2a2a;
            color: white;
            margin-bottom: 10px;
        }

        textarea {
            height: 80px;
            resize: none;
        }

        .btn {
            background: #8a2be2;
            padding: 8px 14px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            transition: 0.3s;
            margin: 2px;
        }

        .btn:hover {
            background: #9d4bff;
        }

        .delete {
            background: crimson;
        }

        .delete:hover {
            background: red;
        }

        .complete {
            background: green;
        }

        .complete:hover {
            background: limegreen;
        }

        .task-list {
            margin-top: 25px;
            padding: 15px;
            background: #222;
            border-radius: 10px;
        }

        .task-item {
            border-bottom: 1px solid #cac0c0ff;
            padding: 10px 0;
        }

        .task-item:last-child {
            border-bottom: none;
        }

        .status-pending {
            color: orange;
            font-weight: bold;
        }

        .status-completed {
            color: lightgreen;
            font-weight: bold;
            text-decoration: line-through;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Student Study Planner</h1> <!-- Task Form -->
        <form method="POST"> <label>Subject</label> <input type="text" name="subject" placeholder="e.g. Mathematics"
                required> <label>Task</label> <textarea name="task" placeholder="Describe the study task..."
                required></textarea> <label>Due Date</label> <input type="date" name="due_date" required> <button
                type="submit" name="add_task" class="btn">Add To Planner</button> </form> <!-- Display Tasks -->
        <div class="task-list">
            <h3> Upcoming Tasks</h3>
            <?php if ($tasks->num_rows > 0) {
                while ($row = $tasks->fetch_assoc()) {
                    $statusClass = $row['status'] == 'Completed' ? 'status-completed' : 'status-pending';
                    echo "<div class='task-item'> <p><b>Subject:</b> {$row['subject']}</p> <p><b>Task:</b> {$row['task']}</p> <p><b>Due Date:</b> {$row['due_date']}</p> <p><b>Status:</b> <span class='$statusClass'>{$row['status']}</span></p> <!-- Edit Form --> <form method='POST' style='margin-top:10px;'> <input type='hidden' name='id' value='{$row['id']}'> <input type='text' name='subject' value='{$row['subject']}' required> <textarea name='task' required>{$row['task']}</textarea> <input type='date' name='due_date' value='{$row['due_date']}' required> <select name='status'> <option value='Pending' " . ($row['status'] == 'Pending' ? 'selected' : '') . ">Pending</option> <option value='Completed' " . ($row['status'] == 'Completed' ? 'selected' : '') . ">Completed</option> </select> <button type='submit' name='update_task' class='btn'>Update</button> <a href='?complete={$row['id']}' class='btn complete'>Mark Completed</a> <a href='?delete={$row['id']}' class='btn delete' onclick='return confirm(\"Delete this task?\")'>Delete</a> </form> </div>";
                }
            } else {
                echo "<p>No tasks added yet.</p>";
            } ?>
        </div>
    </div>
</body>

</html>