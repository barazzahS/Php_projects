<?php include('includes/db.php'); ?>
<?php include('partial/header.php'); ?>

<h2 class="mb-4">Upcoming Events</h2>

<?php $search = isset($_GET['search']) ? $_GET['search'] : ''; ?>

<form method="GET" class="mb-4">
    <input type="text" name="search" class="form-control" placeholder="Search events..." value="<?php echo htmlspecialchars($search); ?>">
</form>

<div class="row">
<?php 
    if (!empty($search)) {
        $stmt = $conn->prepare("SELECT * FROM events WHERE title LIKE CONCAT('%', ?, '%') ORDER BY event_date ASC");
        $stmt->bind_param("s", $search);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
    }

    while($row = $result->fetch_assoc()):
?>
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
            <img src="images/<?php echo $row['image']; ?>" alt="event" class="card-img-top img-thumbnail img-fluid" style="height:250px; object-fit:fill">
            <div class="card-body">
                <h4 class="card-title"><?php echo $row['title']; ?></h4>
                <p><small class="text-secondary"><?php echo $row['event_date']; ?></small></p>
                <p class="text-muted"><?php echo substr($row['description'],0,80); ?>...</p>
                <a href="event.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Event details</a>
            </div>
        </div>
    </div>
<?php endwhile; ?>

</div>
<?php include('partial/footer.php') ?>