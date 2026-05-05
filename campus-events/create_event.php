<?php
include('includes/db.php');
include('partial/header.php');
include('includes/auth.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $location = $_POST['location'];

    // Handle image upload
    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $image);

    $stmt = $conn->prepare("INSERT INTO events (title, description, event_date, location, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $title, $description, $date, $location, $image);
    $stmt->execute();

    echo "<div class='alert alert-success'>Event created successfully!</div>";
}
?>

<h2>Create Event</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" class="form-control mb-3" placeholder="Event Title" required>

    <textarea name="description" class="form-control mb-3" placeholder="Description" required></textarea>

    <input type="date" name="date" class="form-control mb-3" required>

    <input type="text" name="location" class="form-control mb-3" placeholder="Location" required>

    <input type="file" name="image" class="form-control mb-3" required>

    <button class="btn btn-primary">Create Event</button>
</form>

<?php include('partial/footer.php'); ?>