<?php
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

    if ($event_id <= 0 || $user_id <= 0) {
        header("Location: index.php?error=Invalid event or user.");
        exit();
    }

    $check_sql = "SELECT * FROM bookings WHERE e_id = ? AND uid = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $event_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        header("Location: index.php?error=You have already booked this event.");
        exit();
    }

    $sql = "INSERT INTO bookings (e_id, uid) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $event_id, $user_id);

    if ($stmt->execute()) {
        header("Location: index.php?message=Event booked successfully!");
        exit();
    } else {
        header("Location: index.php?error=Failed to book event. Please try again.");
        exit();
    }
}

$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($event_id <= 0) {
    header("Location: index.php?error=Invalid event selected.");
    exit();
}

$event_sql = "SELECT * FROM events WHERE id = ?";
$stmt = $conn->prepare($event_sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event_result = $stmt->get_result();

if ($event_result->num_rows === 0) {
    header("Location: index.php?error=Event not found.");
    exit();
}
$event = $event_result->fetch_assoc();

include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <?php if (!empty($event['image'])) : ?>
            <img src="<?php echo str_replace('../', '/EVENT/', htmlspecialchars($event['image'])); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($event['name']); ?>" style="height: 350px; object-fit: cover;">
        <?php else : ?>
            <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80" class="card-img-top" alt="Event image" style="height: 350px; object-fit: cover;">
        <?php endif; ?>
        <div class="card-body">
            <h2 class="card-title"><?php echo htmlspecialchars($event['name']); ?></h2>
            <p class="card-text">
                <strong>Date:</strong> <?php echo htmlspecialchars($event['date']); ?><br>
                <strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?><br>
                <strong>Description:</strong> <?php echo nl2br(htmlspecialchars($event['description'])); ?>
            </p>

            <?php if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) : ?>
                <div class="alert alert-warning" role="alert">
                    You must be logged in to book this event. Please log in first.
                </div>
                <a href="index.php" class="btn btn-secondary">Back to events</a>
            <?php else : ?>
                <form method="POST" action="book_event.php">
                    <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($event_id); ?>">
                    <button type="submit" class="btn btn-primary">Confirm Booking</button>
                    <a href="index.php" class="btn btn-link">Cancel</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>