<?php
session_start();
include("config.php");

// Allow only admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

// Validate ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "Invalid Case ID.";
    exit;
}

// Fetch current record
$result = $conn->query("SELECT * FROM missing_persons WHERE id = $id");
if($result->num_rows == 0){
    echo "Record not found.";
    exit;
}
$data = $result->fetch_assoc();

// Handle update
if(isset($_POST['update'])){
    $full_name = $_POST['full_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $last_seen = $_POST['last_seen_location'];
    $date_missing = $_POST['date_missing'];

    $photo = $data['photo'];

    if(isset($_FILES['photo']['name']) && $_FILES['photo']['name'] != "") {
        $photo = time() . "_" . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "assets/uploads/" . $photo);
    }

    $sql = "UPDATE missing_persons SET 
            full_name='$full_name', 
            age='$age',
            gender='$gender',
            last_seen_location='$last_seen',
            date_missing='$date_missing',
            photo='$photo'
            WHERE id=$id";

    if($conn->query($sql)){
        header("Location: view_missing.php?msg=updated");
        exit();
    } else {
        $msg = "Something went wrong!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Case | Missing Person System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3>Edit Missing Person Case</h3>
    <a href="view_missing.php" class="btn btn-secondary btn-sm mb-3">← Back to Cases</a>

    <?php if(isset($msg)) echo "<div class='alert alert-danger'>$msg</div>"; ?>

    <div class="card shadow p-4">
        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" 
                       value="<?= $data['full_name']; ?>" required>
            </div>

            <div class="mb-3">
                <label>Age</label>
                <input type="number" name="age" class="form-control" 
                       value="<?= $data['age']; ?>" required>
            </div>

            <div class="mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="Male" <?= ($data['gender']=="Male")?"selected":"" ?>>Male</option>
                    <option value="Female" <?= ($data['gender']=="Female")?"selected":"" ?>>Female</option>
                    <option value="Other" <?= ($data['gender']=="Other")?"selected":"" ?>>Other</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Last Seen Location</label>
                <input type="text" name="last_seen_location" class="form-control" 
                       value="<?= $data['last_seen_location']; ?>" required>
            </div>

            <div class="mb-3">
                <label>Date Missing</label>
                <input type="date" name="date_missing" class="form-control" 
                       value="<?= $data['date_missing']; ?>" required>
            </div>

            <div class="mb-3">
                <label>Photo (leave empty to keep current)</label>
                <input type="file" name="photo" class="form-control">
                <br>
                <?php if(!empty($data['photo'])): ?>
                    <img src="assets/uploads/<?= $data['photo']; ?>" width="120" class="img-thumbnail">
                <?php endif; ?>
            </div>

            <button type="submit" name="update" class="btn btn-primary">Update Case</button>

        </form>
    </div>
</div>

</body>
</html>
