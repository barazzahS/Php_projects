<?php
include('includes/db.php');
include('partial/header.php');

if (!isset($_GET['id'])) {
    die("Event not found");
    echo "<script>alert('Invalid event ID');</script>";
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();

$isLoggedIn = isset($_SESSION['user_id']);
$isRegistered = false;

if ($isLoggedIn) {
    $user_id = $_SESSION['user_id'];

    // Check if already registered
    $check = $conn->prepare("SELECT * FROM registrations WHERE user_id = ? AND event_id = ?");
    $check->bind_param("ii", $user_id, $id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $isRegistered = true;
    }
}

// Handle registration
if (isset($_POST['register'])) {
    if (!$isLoggedIn) {
        echo "<div class='alert alert-warning'>Please login first</div>";
    } else if (!$isRegistered) {
        $stmt = $conn->prepare("INSERT INTO registrations (user_id, event_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $id);
        $stmt->execute();

        echo "<div class='alert alert-success'>Successfully registered!</div>";
        $isRegistered = true;
    }
}
?>

<div class="row">
    <div class="col-md-4">
        <img src="images/<?php echo $event['image']; ?>" class="img-fluid">
    </div>

    <div class="col-md-8">
        <h2><?php echo $event['title']; ?></h2>
        <p><strong>Date:</strong> <?php echo $event['event_date']; ?></p>
        <p><strong>Location:</strong> <?php echo $event['location']; ?></p>
        <p><?php echo $event['description']; ?></p>

        <form method="POST">
            <?php if (!$isLoggedIn): ?>
                <a href="login.php" class="btn btn-warning">Login to Register</a>

            <?php elseif ($isRegistered): ?>
                <button class="btn btn-secondary" disabled>Already Registered</button>

            <?php else: ?>
                <button name="register" class="btn btn-success">Register for Event</button>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php include('partial/footer.php'); ?>