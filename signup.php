<?php
include 'db_connect.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($email) && !empty($password)) {
        // Check if email already exists
        $sql_check = "SELECT id FROM users WHERE email = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $message = '<div class="alert alert-danger" role="alert">This email is already registered.</div>';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $username, $email, $hashed_password);

            if ($stmt->execute()) {
                header("location: login.php");
                exit;
            } else {
                $message = '<div class="alert alert-danger" role="alert">Error: ' . $stmt->error . '</div>';
            }
            $stmt->close();
        }
        $stmt_check->close();
    } else {
        $message = '<div class="alert alert-warning" role="alert">Please fill in all fields.</div>';
    }
}
$conn->close();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Signup - Brew n Beans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/clg.css">
</head>
<body>
    <section class="l3">
        <form class="l2" method="post" action="signup.php">
            <img src="img/hot-coffee-rounded-cup-on-a-plate-from-side-view.png" class="img-fluid w-25 h-25 d-flex mx-auto mb-3" alt="">
            <h1 class="text-center welcome-text">Create Account</h1>
            <?php echo $message; ?>
            <div>
                <label class="form-label fw-semibold">User Name</label>
                <input type="text" name="username" class="form-control mb-3" required>
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control mb-3" required>
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="d-flex justify-content-center pt-3">
                <button type="submit" class="btn text-white w-50" style="background-color: #6b361d;">Signup</button>
            </div>
            <div class="text-center pt-3">
                 <a href="login.php" class="text-decoration-none text-muted fw-semibold">Already have an account? Login</a>
            </div>
        </form>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>