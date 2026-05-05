<?php
include('includes/db.php');
include('partial/header.php');
include('includes/auth.php');

$event_id = $_GET['event_id'];

// Get event name
$event_stmt = $conn->prepare("SELECT title FROM events WHERE id = ?");
$event_stmt->bind_param("i", $event_id);
$event_stmt->execute();
$event_result = $event_stmt->get_result();
$event = $event_result->fetch_assoc();

echo "<h2>Registered Users for: " . $event['title'] . "</h2>";

// Fetch users
$stmt = $conn->prepare("
    SELECT users.name, users.email 
    FROM registrations
    JOIN users ON registrations.user_id = users.id
    WHERE registrations.event_id = ?
");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<table class="table table-bordered mt-3">
    <tr>
        <th>Name</th>
        <th>Email</th>
    </tr>

<?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
    </tr>
<?php endwhile; ?>
</table>

<?php include('partial/footer.php'); ?>