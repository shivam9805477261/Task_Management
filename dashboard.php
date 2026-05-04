<?php
session_start();
include 'db.php';

// TEMP user (remove after login system)
$_SESSION['user_id'] = 1;
$user_id = $_SESSION['user_id'];

/* ================= ADD TASK ================= */
if(isset($_POST['add_task'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'];

    mysqli_query($conn, "INSERT INTO tasks 
    (user_id, title, description, status, priority, due_date)
    VALUES 
    ('$user_id', '$title', '$description', '$status', '$priority', '$due_date')");

    header("Location: add_task.php");
    exit();
}

/* ================= DELETE TASK ================= */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM tasks WHERE id='$id'");
    header("Location: add_task.php");
    exit();
}

/* ================= UPDATE TASK ================= */
if(isset($_POST['update_task'])){
    $id = $_POST['task_id'];
    $title = $_POST['title'];
    $status = $_POST['status'];
    $priority = $_POST['priority'];

    mysqli_query($conn, "UPDATE tasks SET 
        title='$title',
        status='$status',
        priority='$priority'
        WHERE id='$id'
    ");

    header("Location: add_task.php");
    exit();
}

/* ================= FETCH TASKS ================= */
$result = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' ORDER BY id DESC");

/* ================= EDIT MODE ================= */
$edit_data = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM tasks WHERE id='$id'");
    $edit_data = mysqli_fetch_assoc($res);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(120deg, #667eea, #764ba2);
    padding: 20px;
    color: #333;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
    margin-bottom: 20px;
}


.home {
    background: #ff4d4d;
    border: none;
    padding: 10px 18px;
    border-radius: 25px;
    color: #fff;
    cursor: pointer;
}

/* Card */
.card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Form */
input, textarea, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
}

button {
    padding: 10px;
    background: #667eea;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
}

/* Table */
table {
    width: 100%;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    border-collapse: collapse;
}

th {
    background: #667eea;
    color: #fff;
}

th, td {
    padding: 12px;
    text-align: center;
}

/* Action buttons */
.edit {
    background: orange;
    padding: 5px 10px;
    border-radius: 5px;
    color: #fff;
}

.delete {
    background: red;
    padding: 5px 10px;
    border-radius: 5px;
    color: #fff;
}


</style>

<body>
      
<!-- HEADER -->
<div class="header">
    <h2>📋 Task Dashboard</h2>
    
     <form action="admindashboard.php" method="POST">
        <button class="home">Home</button>
    </form>
</div>

<!-- FORM -->
<div class="card">
    <h3><?php echo $edit_data ? "✏ Edit Task" : "➕ Add Task"; ?></h3>

    <form method="POST">
        <input type="hidden" name="task_id" value="<?php echo $edit_data['id'] ?? ''; ?>">

        <input type="text" name="title" placeholder="Title"
            value="<?php echo $edit_data['title'] ?? ''; ?>" required>

        <textarea name="description" placeholder="Description"><?php echo $edit_data['description'] ?? ''; ?></textarea>

        <select name="status">
            <option value="Pending" <?php if(($edit_data['status'] ?? '')=="Pending") echo "selected"; ?>>Pending</option>
            <option value="Completed" <?php if(($edit_data['status'] ?? '')=="Completed") echo "selected"; ?>>Completed</option>
        </select>

        <select name="priority">
            <option value="Low" <?php if(($edit_data['priority'] ?? '')=="Low") echo "selected"; ?>>Low</option>
            <option value="Medium" <?php if(($edit_data['priority'] ?? '')=="Medium") echo "selected"; ?>>Medium</option>
            <option value="High" <?php if(($edit_data['priority'] ?? '')=="High") echo "selected"; ?>>High</option>
        </select>

        <input type="date" name="due_date" value="<?php echo $edit_data['due_date'] ?? ''; ?>">

        <?php if($edit_data){ ?>
            <button name="update_task">Update Task</button>
        <?php } else { ?>
            <button name="add_task">Add Task</button>
        <?php } ?>
    </form>
</div>

<!-- TABLE -->
<div class="card">
<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Status</th>
        <th>Priority</th>
        <th>Due</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['status']; ?></td>
        <td><?php echo $row['priority']; ?></td>
        <td><?php echo $row['due_date']; ?></td>
        <td>
            <a class="edit" href="?edit=<?php echo $row['id']; ?>">Edit</a>
            <a class="delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>
</div>

</body>
</html>