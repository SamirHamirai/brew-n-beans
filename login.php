<?php
session_start();
include 'db_connect.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, username, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['id'] = $user['id'];
            header("location: front.php");
            exit;
        } else {
            $message = '<div class="alert alert-danger" role="alert">Invalid password.</div>';
        }
    } else {
        $message = '<div class="alert alert-danger" role="alert">No user found with that email.</div>';
    }
    $stmt->close();
}
$conn->close();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Brew n Beans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/clg.css">
</head>
<body>
    <section class="l1">
        <form class="l2" method="post" action="login.php">
            <img src="img/hot-coffee-rounded-cup-on-a-plate-from-side-view.png" class="img-fluid w-25 h-25 d-flex mx-auto mb-3" alt="">
            <h1 class="text-center welcome-text">Welcome Back</h1>
            <?php echo $message; ?>
            <div>
                <input type="email" name="email" class="form-control mb-4" placeholder="Email address" required>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="d-flex justify-content-center pt-3">
                <button type="submit" class="btn text-white w-100" style="background-color: #6b361d;">Login</button>
            </div>
            <div class="d-flex justify-content-between pt-3">
                <a href="#" class="text-decoration-none text-muted fw-semibold">Forgot Password?</a>
                <a href="signup.php" class="text-decoration-none text-muted fw-semibold">Create an Account</a>
            </div>
             <div class="text-center pt-3">
                <a href="Landing.php" class="text-decoration-none text-muted fw-semibold">Back to Home</a>
            </div>
        </form>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>