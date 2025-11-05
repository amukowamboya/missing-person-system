<?php
session_start();

// Only allow admin access
if(!isset($_SESSION['full_name']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | Missing Person System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Missing Person Admin</a>
    <div class="d-flex">
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
    <h2 class="mb-3">Welcome Admin, <?php echo $_SESSION['full_name']; ?> 👋</h2>

    <div class="row">
        <div class="col-md-4 mb-3">
            <a href="add_missing.php" class="btn btn-primary w-100 p-3">➕ Add Missing Person</a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="view_missing.php" class="btn btn-success w-100 p-3">📋 Manage Cases</a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="manage_users.php" class="btn btn-info w-100 p-3">👥 Manage Users</a>
        </div>
    </div>
</div>

</body>
</html>
