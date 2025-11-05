<?php
session_start();
include("config.php");

// Only allow admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

$message = "";

// Ensure upload directory exists
$upload_dir = "assets/uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if(isset($_POST['submit'])){
    $full_name = trim($_POST['full_name']);
    $age = trim($_POST['age']);
    $gender = trim($_POST['gender']);
    $last_seen = trim($_POST['last_seen']);
    $date_missing = trim($_POST['date_missing']);

    $photo = "";
    if(!empty($_FILES['photo']['name'])){
        $photo = time() . "_" . basename($_FILES["photo"]["name"]);
        $target_file = $upload_dir . $photo;
        move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
    }

    $sql = $conn->prepare("INSERT INTO missing_persons (full_name, age, gender, last_seen_location, date_missing, photo)
                           VALUES (?, ?, ?, ?, ?, ?)");
    $sql->bind_param("sissss", $full_name, $age, $gender, $last_seen, $date_missing, $photo);

    if($sql->execute()){
        $message = "<div class='alert alert-success'>✅ Missing person added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Error adding record.</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Missing Person</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2>Add Missing Person</h2>
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

    <?= $message ?>

    <form method="POST" enctype="multipart/form-data" class="card p-4 shadow">
        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="">-- Select --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Last Seen Location</label>
            <input type="text" name="last_seen" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Date Missing</label>
            <input type="date" name="date_missing" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Photo</label>
            <input type="file" name="photo" class="form-control">
        </div>

        <button type="submit" name="submit" class="btn btn-primary w-100">Save Details</button>
    </form>
</div>
</body>
</html>
