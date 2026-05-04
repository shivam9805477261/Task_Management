<?php
session_start();
include 'db.php';

/* ================= SECURITY (optional but recommended) ================= */
// if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
//     header("Location: login.php");
//     exit();
// }

/* ================= DELETE TASK (SOFT) ================= */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "UPDATE tasks SET is_deleted=1 WHERE id='$id'");
    header("Location: admindashboard.php");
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

    header("Location: admindashboard.php");
    exit();
}

/* ================= DELETE USER (SOFT) ================= */
if(isset($_GET['delete_user'])){
    $id = $_GET['delete_user'];
    mysqli_query($conn, "UPDATE users SET is_deleted=1 WHERE id='$id'");
    header("Location: admindashboard.php");
    exit();
}

/* ================= UPDATE USER ================= */
if(isset($_POST['update_user'])){
    $id = $_POST['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    mysqli_query($conn, "UPDATE users SET 
        name='$name',
        email='$email',
        role='$role'
        WHERE id='$id'
    ");

    header("Location: admindashboard.php");
    exit();
}

/* ================= FETCH USERS ================= */
$users = mysqli_query($conn, "SELECT * FROM users WHERE is_deleted=0 ORDER BY id DESC");

/* ================= FETCH TASKS ================= */
$tasks = mysqli_query($conn, "
    SELECT tasks.*, users.name, users.email 
    FROM tasks 
    JOIN users ON tasks.user_id = users.id
    WHERE tasks.is_deleted = 0
    ORDER BY tasks.id DESC
");

/* ================= EDIT TASK ================= */
$edit_data = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM tasks WHERE id='$id'");
    $edit_data = mysqli_fetch_assoc($res);
}

/* ================= EDIT USER ================= */
$user_edit = null;
if(isset($_GET['edit_user'])){
    $id = $_GET['edit_user'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
    $user_edit = mysqli_fetch_assoc($res);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f6fb;
    padding: 20px;
}

h1 {
    margin-bottom: 20px;
}

.card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

th {
    background: #667eea;
    color: #fff;
}

a {
    padding: 5px 10px;
    border-radius: 5px;
    text-decoration: none;
}

.edit {
    background: orange;
    color: #fff;
}

.delete {
    background: red;
    color: #fff;
}

button {
    padding: 8px 12px;
    background: #667eea;
    color: #fff;
    border: none;
    cursor: pointer;
}

input, select {
    width: 100%;
    padding: 8px;
    margin: 5px 0;
}
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f6fb;
    padding: 20px;
}

/* ===== TOP BAR (NEW) ===== */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.actions {
    display: flex;
    gap: 10px;
}

.add-btn {
    background: linear-gradient(45deg, #28a745, #218838);
    color: #fff;
    padding: 10px 15px;
    border-radius: 25px;
    border: none;
    cursor: pointer;
}

.logout-btn {
    background: linear-gradient(45deg, #ff4d4d, #ff1a1a);
    color: #fff;
    padding: 10px 15px;
    border-radius: 25px;
    border: none;
    cursor: pointer;
}

/* ===== EXISTING STYLE ===== */
h1 { margin-bottom: 20px; }

.card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

th {
    background: #667eea;
    color: #fff;
}

a {
    padding: 5px 10px;
    border-radius: 5px;
    text-decoration: none;
}

.edit {
    background: orange;
    color: #fff;
}

.delete {
    background: red;
    color: #fff;
}

button {
    padding: 8px 12px;
    background: #667eea;
    color: #fff;
    border: none;
    cursor: pointer;
}

input, select {
    width: 100%;
    padding: 8px;
    margin: 5px 0;
}
.add-btn {
    background: linear-gradient(45deg, #28a745, #218838);
    color: #fff;
    padding:8px 10px;
    border-radius: 25px;
    text-decoration: none;
    display: inline-block;
}
</style>

<body>


<!-- ===== TOP BAR (ADDED ONLY) ===== -->
<div class="top-bar">
    <h1>👑 Admin Dashboard</h1>

    <div class="actions">
        <!-- Add Task Button -->
      <a href="dashboard.php">
    <button class="add-btn">➕ Add Task</button>
</a>

        <!-- Logout Button -->
      
        <form action="logout.php" method="POST" style="margin:0;">
            <button class="logout-btn" onclick="return confirm('Logout?')">Logout</button>
        </form>
       
    </div>
</div>


<!-- ================= EDIT USER ================= -->
<?php if($user_edit){ ?>
<div class="card">
    <h2>✏ Edit User</h2>
    <form method="POST">
        <input type="hidden" name="user_id" value="<?php echo $user_edit['id']; ?>">

        <input type="text" name="name" value="<?php echo $user_edit['name']; ?>" required>
        <input type="email" name="email" value="<?php echo $user_edit['email']; ?>" required>

        <select name="role">
            <option value="user" <?php if($user_edit['role']=="user") echo "selected"; ?>>User</option>
            <option value="admin" <?php if($user_edit['role']=="admin") echo "selected"; ?>>Admin</option>
        </select>

        <button name="update_user">Update User</button>
    </form>
</div>
<?php } ?>

<!-- ================= USERS ================= -->
<div class="card">
    <h2>👤 Users</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Created</th>
            <th>Action</th>
        </tr>

        <?php while($u = mysqli_fetch_assoc($users)) { ?>
        <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo $u['name']; ?></td>
            <td><?php echo $u['email']; ?></td>
            <td>
                <?php if($u['role']=="admin"){ ?>
                    <span style="color:green;">Admin</span>
                <?php } else { ?>
                    <span style="color:blue;">User</span>
                <?php } ?>
            </td>
            <td><?php echo $u['created_at']; ?></td>
            <td>
                <a class="edit" href="?edit_user=<?php echo $u['id']; ?>">Edit</a>
                <a class="delete" href="?delete_user=<?php echo $u['id']; ?>" onclick="return confirm('Delete user?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- ================= EDIT TASK ================= -->
<?php if($edit_data){ ?>
<div class="card">
    <h2>✏ Edit Task</h2>
    <form method="POST">
        <input type="hidden" name="task_id" value="<?php echo $edit_data['id']; ?>">

        <input type="text" name="title" value="<?php echo $edit_data['title']; ?>" required>

        <select name="status">
            <option value="Pending" <?php if($edit_data['status']=="Pending") echo "selected"; ?>>Pending</option>
            <option value="Completed" <?php if($edit_data['status']=="Completed") echo "selected"; ?>>Completed</option>
        </select>

        <select name="priority">
            <option value="Low" <?php if($edit_data['priority']=="Low") echo "selected"; ?>>Low</option>
            <option value="Medium" <?php if($edit_data['priority']=="Medium") echo "selected"; ?>>Medium</option>
            <option value="High" <?php if($edit_data['priority']=="High") echo "selected"; ?>>High</option>
        </select>

        <button name="update_task">Update Task</button>
    </form>
</div>
<?php } ?>

<!-- ================= TASKS ================= -->
<div class="card">
    <h2>📋 All Tasks</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Email</th>
            <th>Title</th>
            <th>Status</th>
            <th>Priority</th>
            <th>Due</th>
            <th>Action</th>
        </tr>

        <?php while($t = mysqli_fetch_assoc($tasks)) { ?>
        <tr>
            <td><?php echo $t['id']; ?></td>
            <td><?php echo $t['name']; ?></td>
            <td><?php echo $t['email']; ?></td>
            <td><?php echo $t['title']; ?></td>
            <td><?php echo $t['status']; ?></td>
            <td><?php echo $t['priority']; ?></td>
            <td><?php echo $t['due_date']; ?></td>
            <td>
                <a class="edit" href="?edit=<?php echo $t['id']; ?>">Edit</a>
                <a class="delete" href="?delete=<?php echo $t['id']; ?>" onclick="return confirm('Delete task?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>