<?php
include('includes/db.php');
include('partial/header.php');
include('includes/auth.php');
?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php
            if ($_GET['success'] == 'deleted') {
                echo "Event deleted successfully!";
            } elseif ($_GET['success'] == 'created') {
                echo "Event created successfully!";
            } elseif ($_GET['success'] == 'updated') {
                echo "Event updated successfully!";
            }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h2 class="mb-4">Admin Dashboard</h2>

<a href="create_event.php" class="btn btn-success mb-3">Create Event</a>

<table class="table table-bordered">
    <tr>
        <th>Title</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>

<?php
$result = $conn->query("SELECT * FROM events");

while ($row = $result->fetch_assoc()):
?>
    <tr>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['event_date']; ?></td>
        <td>
            <a href="edit_event.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete_event.php?id=<?php echo $row['id']; ?>" 
                class="btn btn-danger btn-sm"
                onclick="return confirm('Are you sure you want to delete this event?');">
                Delete
            </a>
            <a href="view_users.php?event_id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">View Attendees</a>
        </td>
    </tr>
<?php endwhile; ?>
</table>

<?php include('partial/footer.php'); ?>