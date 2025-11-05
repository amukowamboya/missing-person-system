<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM missing_persons ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>View Missing Cases</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2>Missing Persons Cases</h2>
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Age</th>
                <th>Last Seen</th>
                <th>Date Missing</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>

            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td>
                    <?php if($row['photo'] != "") { ?>
                        <img src="assets/uploads/<?= $row['photo'] ?>" width="60" height="60" style="object-fit:cover;">
                    <?php } ?>
                </td>
                <td><?= $row['full_name'] ?></td>
                <td><?= $row['age'] ?></td>
                <td><?= $row['last_seen_location'] ?></td>
                <td><?= $row['date_missing'] ?></td>
                <td><?= $row['status'] ?: "Missing" ?></td>
            </tr>
            <?php } ?>

        </tbody>
    </table>
</div>

</body>
</html>
