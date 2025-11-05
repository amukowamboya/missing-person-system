<?php
session_start();
include("config.php");

if(isset($_POST['register'])){
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if($password !== $confirm_password){
        $error = "Passwords do not match!";
    } else {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM public_users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if($result->num_rows > 0){
            $error = "Email already exists!";
        } else {
            // Insert new user
            $sql = $conn->prepare("INSERT INTO public_users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            $sql->bind_param("ssss", $full_name, $email, $phone, $password_hashed);

            if($sql->execute()){
                // Auto login after registration
                $user_id = $sql->insert_id;
                $_SESSION['public_user_id'] = $user_id;
                $_SESSION['public_user_name'] = $full_name;

                header("Location: public_dashboard.php");
                exit();
            } else {
                $error = "Error occurred! Try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Registration | Missing Person System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-3">User Registration</h3>

        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>

            <button type="submit" name="register" class="btn btn-success w-100">Register & Login</button>
        </form>

        <a href="publiclogin.php" class="d-block text-center mt-2">Already have an account? Login</a>
        <a href="login.php" class="d-block text-center mt-1 small">Admin Login</a>
    </div>
</div>
</body>
</html>
