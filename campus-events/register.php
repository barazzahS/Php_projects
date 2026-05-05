<?php
include('includes/db.php');
include('partial/header.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $password_test = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];

    if($password_test === $confirm_password){
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Registration successful! <a href='login.php'>Login here</a></div>";
        } else {
            echo "<div class='alert alert-danger'>Error: Email may already exist</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Error: Password and Password Confirmation don't match</div>";
    }

}
?>

<div class="card p-4 w-50">
    <h2>Register</h2>

    <form method="POST">
        <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <input type="password" name="confirm-password" class="form-control mb-3" placeholder="Confirm Password" required>

        <button class="btn btn-primary w-100">Register</button>
    </form>
</div>

<?php include('partial/footer.php'); ?>