<?php
session_start();

if(!isset($_SESSION['public_user_id'])){
    header("Location: publiclogin.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard | Missing Person System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Missing Person Portal</a>
    <div class="d-flex">
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
    <h2 class="mb-3">Welcome, <?php echo $_SESSION['public_user_name']; ?> 👋</h2>

    <div class="row">
        <div class="col-md-3 mb-3">
            <a href="report_missing.php" class="btn btn-primary w-100 p-3">🚨 Report Missing Person</a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="my_reports.php" class="btn btn-success w-100 p-3">📁 My Reports</a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="view_public_missing.php" class="btn btn-info w-100 p-3">🌍 View All Missing Persons</a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="alert_settings.php" class="btn btn-warning w-100 p-3">⚡ Alert Settings</a>
        </div>
    </div>
</div>

</body>
</html>
