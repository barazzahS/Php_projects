<?php
include('includes/db.php');
include('partial/header.php');
include('includes/auth.php');

$id = $_GET['id'];

// Fetch event
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();

// Update event
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $location = $_POST['location'];

    $stmt = $conn->prepare("UPDATE events SET title=?, description=?, event_date=?, location=? WHERE id=?");
    $stmt->bind_param("ssssi", $title, $description, $date, $location, $id);
    $stmt->execute();

    echo "<div class='alert alert-success'>Event updated!</div>";
}
?>

<h2>Edit Event</h2>

<form method="POST">
    <input type="text" name="title" value="<?php echo $event['title']; ?>" class="form-control mb-3">
    <textarea name="description" class="form-control mb-3"><?php echo $event['description']; ?></textarea>
    <input type="date" name="date" value="<?php echo $event['event_date']; ?>" class="form-control mb-3">
    <input type="text" name="location" value="<?php echo $event['location']; ?>" class="form-control mb-3">

    <button class="btn btn-primary">Update Event</button>
</form>

<?php include('partial/footer.php'); ?>