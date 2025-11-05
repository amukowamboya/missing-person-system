<?php
session_start();
include("config.php");

$message = "";

if(isset($_POST['submit'])){
    $full_name = $_POST['full_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $last_seen = $_POST['last_seen'];
    $date_missing = $_POST['date_missing'];
    $reporter_name = $_POST['reporter_name'];
    $reporter_phone = $_POST['reporter_phone'];

    // Handle photo upload
    $photo = "";
    if(!empty($_FILES['photo']['name'])){
        $target_dir = "assets/uploads/";
        $photo = time() . "_" . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $photo;
        move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
    }

    $sql = "INSERT INTO missing_persons (full_name, age, gender, last_seen_location, date_missing, photo, reporter_name, reporter_phone, status)
            VALUES ('$full_name', '$age', '$gender', '$last_seen', '$date_missing', '$photo', '$reporter_name', '$reporter_phone', 'Pending')";

    if($conn->query($sql)){
        $message = "<div class='alert alert-success'>✅ Report submitted successfully! Authorities will review this.</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Error: ".$conn->error."</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Report Missing Person</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2>Report a Missing Person</h2>

    <?= $message ?>

    <form method="POST" enctype="multipart/form-data" class="card p-4 shadow">
        
        <h5>Missing Person Details</h5>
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
                <option>Male</option>
                <option>Female</option>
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
            <label>Photo (optional)</label>
            <input type="file" name="photo" class="form-control">
        </div>

        <hr>
        <h5>Reporter Information</h5>

        <div class="mb-3">
            <label>Your Name</label>
            <input type="text" name="reporter_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Your Phone</label>
            <input type="text" name="reporter_phone" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary w-100">Submit Report</button>
    </form>
</div>
</body>
</html>
