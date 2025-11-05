<?php
session_start();
include("config.php");

if(!isset($_SESSION['public_user_id'])){
    header("Location: publiclogin.php");
    exit();
}

$user_id = $_SESSION['public_user_id'];

// Fetch existing preferences or create default if not exists
$stmt = $conn->prepare("SELECT * FROM user_alert_preferences WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$preferences = $result->fetch_assoc();

if(!$preferences){
    // Insert default preferences
    $insert = $conn->prepare("INSERT INTO user_alert_preferences (user_id, sms_alert, email_alert) VALUES (?, 1, 1)");
    $insert->bind_param("i", $user_id);
    $insert->execute();
    $preferences = ['sms_alert' => 1, 'email_alert' => 1];
}

// Handle form submission
if(isset($_POST['save'])){
    $sms_alert = isset($_POST['sms_alert']) ? 1 : 0;
    $email_alert = isset($_POST['email_alert']) ? 1 : 0;

    $update = $conn->prepare("UPDATE user_alert_preferences SET sms_alert = ?, email_alert = ? WHERE user_id = ?");
    $update->bind_param("iii", $sms_alert, $email_alert, $user_id);

    if($update->execute()){
        $success = "Preferences updated successfully!";
        $preferences['sms_alert'] = $sms_alert;
        $preferences['email_alert'] = $email_alert;
    } else {
        $error = "Failed to update preferences. Try again.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Alert Settings | Missing Person System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="public_dashboard.php">Missing Person Portal</a>
    <div class="d-flex">
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
    <h2 class="mb-3">⚡ Alert Settings</h2>

    <?php 
    if(isset($success)) echo "<div class='alert alert-success'>$success</div>";
    if(isset($error)) echo "<div class='alert alert-danger'>$error</div>";
    ?>

    <form method="POST" class="card p-4 shadow" style="max-width: 500px;">
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="sms_alert" id="sms_alert" <?php echo $preferences['sms_alert'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="sms_alert">Enable SMS Alerts</label>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="email_alert" id="email_alert" <?php echo $preferences['email_alert'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="email_alert">Enable Email Alerts</label>
        </div>

        <button type="submit" name="save" class="btn btn-success w-100">Save Preferences</button>
    </form>
</div>

</body>
</html>
