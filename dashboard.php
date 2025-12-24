<?php
session_start();
include "php/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

// Fetch daily quote
$quote_result = mysqli_query($conn, "SELECT * FROM quotes ORDER BY RAND() LIMIT 1");
$quote = mysqli_fetch_assoc($quote_result);

// Fetch user notes
$notes_result = mysqli_query($conn, "SELECT * FROM notes WHERE user_id=".$_SESSION['user_id']." ORDER BY created_at DESC");

// Fetch tasks
$tasks_result = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id=".$_SESSION['user_id']." ORDER BY created_at DESC");

// Fetch theme
$theme_result = mysqli_query($conn, "SELECT * FROM themes WHERE user_id=".$_SESSION['user_id']." ORDER BY id DESC LIMIT 1");
$theme = mysqli_fetch_assoc($theme_result);
$theme_color = $theme['theme_color'] ?? "#FFF0F5";
$theme_image = $theme['theme_image'] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
    <title>LOOM Dashboard</title>
    <style>
        body {
            font-family: 'Comic Sans MS', Arial, sans-serif;
            background-color: <?php echo $theme_color; ?>;
            background-image: url('<?php echo $theme_image; ?>');
            background-size: cover;
            padding: 20px;
            color: #333;
        }
        h1,h2 {color:#FF69B4;}
        a {text-decoration:none; color:#FF1493;}
        .note-form, .notes-container, .tasks-container, .flowchart-container, .theme-container, .quote-container {margin-bottom:30px;}
        
        /* Notes */
        .note-card {
            background-color: #FFF0F5;
            border: 2px solid #FFB6C1;
            border-radius: 12px;
            padding: 15px;
            margin: 10px;
            display: inline-block;
            vertical-align: top;
            width: 250px;
            box-shadow: 3px 3px 6px #FFC0CB;
        }
        .note-card h3 {color:#FF1493; margin:0;}
        .note-card p {color:#8B008B;}
        .note-card small {color:#800080;}
        
        /* Tasks */
        .task-card {background-color:#FFF0F5; border-radius:10px; padding:10px; margin:10px 0;}
        .task-card ul {list-style:none; padding-left:0;}
        .task-card input[type="checkbox"] {margin-right:10px;}

        input, textarea {width:100%; padding:5px; margin:5px 0; border-radius:5px; border:1px solid #ccc;}
        button {background-color:#FF69B4; color:white; padding:5px 10px; border:none; border-radius:5px; cursor:pointer;}
        button:hover {background-color:#FF1493;}
        
        /* Flowchart */
        .flowchart-container {border:2px dashed #FFB6C1; padding:15px; min-height:200px; position:relative;}
        .shape {
            width:100px; height:60px;
            background-color:#FFB6C1;
            border-radius:10px;
            display:inline-block;
            margin:10px;
            text-align:center;
            line-height:60px;
            cursor:move;
            color:white;
            font-weight:bold;
            position:relative;
        }
        
        /* Quote */
        .quote {font-style:italic; color:#8B008B;}
    </style>
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
    <p><a href="logout.php">Logout</a></p>

    <!-- Daily Quote -->
    <div class="quote-container">
        <h2>Daily Quote 🌸</h2>
        <p class="quote"><?php echo $quote['quote_text']; ?></p>
    </div>

    <!-- Add Note Form -->
    <div class="note-form">
        <h2>Add Note ✏️</h2>
        <form method="POST" action="add_note.php">
            <input type="text" name="title" placeholder="Title" required>
            <textarea name="content" placeholder="Your note..." required></textarea>
            <button type="submit">Add Note</button>
        </form>
    </div>

    <!-- Notes Display -->
    <div class="notes-container">
        <h2>Your Notes 📓</h2>
        <?php while($note = mysqli_fetch_assoc($notes_result)) { ?>
            <div class="note-card">
                <h3><?php echo $note['note_title']; ?></h3>
                <p><?php echo nl2br($note['note_content']); ?></p>
                <small>Added on: <?php echo $note['created_at']; ?></small>
            </div>
        <?php } ?>
    </div>

    <!-- Tasks / Checklist -->
    <div class="tasks-container">
        <h2>Tasks ✅</h2>
        <div class="task-card">
            <form method="POST" action="add_task.php">
                <input type="text" name="task" placeholder="Add new task" required>
                <button type="submit">Add Task</button>
            </form>
            <ul>
            <?php while($task = mysqli_fetch_assoc($tasks_result)) { ?>
                <li>
                    <input type="checkbox" <?php if($task['is_completed']) echo "checked"; ?> disabled>
                    <?php echo $task['task_name']; ?>
                </li>
            <?php } ?>
            </ul>
        </div>
    </div>

    <!-- Flowchart Shapes -->
    <div class="flowchart-container">
        <h2>Flowchart Shapes 🔹</h2>
        <div class="shape" draggable="true">Process</div>
        <div class="shape" draggable="true">Decision</div>
        <div class="shape" draggable="true">Start/End</div>
    </div>

    <!-- Theme Selector -->
    <div class="theme-container">
        <h2>Change Theme 🎨</h2>
        <form method="POST" action="change_theme.php">
            <input type="color" name="theme_color" value="<?php echo $theme_color; ?>">
            <input type="text" name="theme_image" placeholder="Background Image URL" value="<?php echo $theme_image; ?>">
            <button type="submit">Apply Theme</button>
        </form>
    </div>

    <script>
        // Drag and drop for flowchart shapes
        const shapes = document.querySelectorAll('.shape');
        shapes.forEach(shape => {
            shape.addEventListener('dragstart', e => {
                e.dataTransfer.setData('text/plain', shape.innerText);
            });
        });

        const container = document.querySelector('.flowchart-container');
        container.addEventListener('dragover', e => e.preventDefault());
        container.addEventListener('drop', e => {
            e.preventDefault();
            const text = e.dataTransfer.getData('text');
            const newShape = document.createElement('div');
            newShape.className = 'shape';
            newShape.style.position = 'absolute';
            newShape.style.left = e.offsetX + 'px';
            newShape.style.top = e.offsetY + 'px';
            newShape.innerText = text;
            container.appendChild(newShape);
        });
    </script>
</body>
</html>
