<?php
include('includes/db.php');
include('partial/header.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Invalid credentials</div>";
    }
}
?>
<div class="align-items-center justify-content-center justify align-content-center">
    <div class="card p-3 w-50">
        <h2 class="text-center">Login</h2>
        <form method="POST">
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <button class="btn btn-primary w-100 text-center">Login</button>
        </form>
    </div>
</div>

<?php include('partial/footer.php'); ?>