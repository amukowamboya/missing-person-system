<?php
session_start();
require_once "config.php";

// Validate id from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<p style='padding:20px;'>Invalid ID. <a href='view_missing.php'>Back</a></p>";
    exit;
}

// Fetch record
$stmt = $conn->prepare("SELECT * FROM missing_persons WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "<p style='padding:20px;'>Record not found. <a href='view_missing.php'>Back</a></p>";
    exit;
}

$row = $res->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Case Details - <?php echo htmlspecialchars($row['full_name']); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">

    <a href="view_missing.php" class="btn btn-outline-secondary mb-3">← Back to Cases</a>

    <div class="card shadow mb-3">
        <div class="row g-0">

            <div class="col-md-4">
                <?php if (!empty($row['photo']) && file_exists(__DIR__ . "/assets/uploads/" . $row['photo'])): ?>
                    <img src="assets/uploads/<?php echo $row['photo']; ?>" class="img-fluid rounded-start" alt="Photo">
                <?php else: ?>
                    <div class="d-flex justify-content-center align-items-center bg-light" style="height:250px;">
                        <span class="text-muted">No Photo</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-8">
                <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars($row['full_name']); ?></h3>
                    <p class="text-muted">Reported on: <?php echo htmlspecialchars($row['created_at']); ?></p>

                    <ul class="list-group mb-3">
                        <li class="list-group-item"><b>Age:</b> <?php echo $row['age']; ?></li>
                        <li class="list-group-item"><b>Gender:</b> <?php echo $row['gender']; ?></li>
                        <li class="list-group-item"><b>Last Seen:</b> <?php echo htmlspecialchars($row['last_seen_location']); ?></li>
                        <li class="list-group-item"><b>Date Missing:</b> <?php echo htmlspecialchars($row['date_missing']); ?></li>
                    </ul>

                    <div>
                        <?php if (isset($_SESSION['username'])): ?>
                            <a href="edit_case.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                            <a href="delete_case.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this record?');" class="btn btn-danger">Delete</a>
                        <?php endif; ?>
                        <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
