<?php
session_start();

// 1. AUTHENTICATION & ROLE CHECKS
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: /travarsa/index.php?error=Please log in to access the dashboard");
    exit();
}
if ($_SESSION['role'] !== 'admin') {
    header("Location: /travarsa/index.php?error=You do not have permission to access the dashboard");
    exit();
}

include '../includes/db.php';

// 2. FETCH SYSTEM STATS
// Get total events
$events_count_query = "SELECT COUNT(*) AS total FROM events";
$events_count_result = mysqli_query($conn, $events_count_query);
$total_events = ($events_count_result) ? mysqli_fetch_assoc($events_count_result)['total'] : 0;

// Get total users
$users_count_query = "SELECT COUNT(*) AS total FROM users";
$users_count_result = mysqli_query($conn, $users_count_query);
$total_users = ($users_count_result) ? mysqli_fetch_assoc($users_count_result)['total'] : 0;

// Get total bookings
$bookings_count_query = "SELECT COUNT(*) AS total FROM bookings";
$bookings_count_result = mysqli_query($conn, $bookings_count_query);
$total_bookings = ($bookings_count_result) ? mysqli_fetch_assoc($bookings_count_result)['total'] : 0;

// Get recent bookings (limit 5)
$recent_bookings_query = "SELECT b.id, b.booking_date_time, u.username, e.name AS event_name
                          FROM bookings b
                          JOIN users u ON b.uid = u.id
                          JOIN events e ON b.e_id = e.id
                          ORDER BY b.booking_date_time DESC LIMIT 5";
$recent_bookings_result = mysqli_query($conn, $recent_bookings_query);

// Get recent events (limit 4)
$recent_events_query = "SELECT id, name, date, location FROM events ORDER BY date DESC LIMIT 4";
$recent_events_result = mysqli_query($conn, $recent_events_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Travarsa</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }
        .premium-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .bg-gradient-blue {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        }
        .bg-gradient-green {
            background: linear-gradient(135deg, #10b981, #047857);
        }
        .bg-gradient-purple {
            background: linear-gradient(135deg, #8b5cf6, #5b21b6);
        }
        .table-middle td, .table-middle th {
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-light">

<!-- Side-by-side Layout -->
<div class="d-flex w-100">

    <!-- Include permanent sidebar component -->
    <?php include '../includes/sidebar.php'; ?>

    <!-- Main Content Panel -->
    <div id="page-content-wrapper" class="bg-white flex-grow-1" style="min-height: 100vh;">
        
        <!-- Top Navigation / Header -->
        <header class="navbar navbar-light bg-light border-bottom p-3 mb-4">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <span class="navbar-brand mb-0 h1 fw-bold text-dark">Dashboard Overview</span>
                <div class="d-flex align-items-center">
                    <span class="text-muted me-3">Logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                    <span class="badge bg-primary text-uppercase"><?php echo htmlspecialchars($_SESSION['role']); ?></span>
                </div>
            </div>
        </header>

        <!-- Dynamic Content Body -->
        <div class="container-fluid px-4">
            
            <div class="mb-4">
                <h4 class="fw-bold mb-1">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h4>
                <p class="text-muted">Here is a quick summary of your travel booking system.</p>
            </div>

            <!-- Stats Grid -->
            <div class="row g-4 mb-4">
                <!-- Stat Card 1: Users -->
                <div class="col-md-4">
                    <div class="card p-4 stat-card bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted fw-semibold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Total Users</span>
                                <h2 class="fw-bold mb-0 mt-1"><?php echo htmlspecialchars($total_users); ?></h2>
                            </div>
                            <div class="icon-box bg-gradient-blue text-white">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stat Card 2: Events -->
                <div class="col-md-4">
                    <div class="card p-4 stat-card bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted fw-semibold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Active Events</span>
                                <h2 class="fw-bold mb-0 mt-1"><?php echo htmlspecialchars($total_events); ?></h2>
                            </div>
                            <div class="icon-box bg-gradient-green text-white">
                                <i class="bi bi-calendar-event-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stat Card 3: Bookings -->
                <div class="col-md-4">
                    <div class="card p-4 stat-card bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted fw-semibold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Bookings Made</span>
                                <h2 class="fw-bold mb-0 mt-1"><?php echo htmlspecialchars($total_bookings); ?></h2>
                            </div>
                            <div class="icon-box bg-gradient-purple text-white">
                                <i class="bi bi-ticket-perforated-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Recent Bookings Table -->
                <div class="col-lg-7">
                    <div class="card p-4 premium-card bg-white h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="fw-bold mb-0">Recent Bookings</h5>
                            <a href="/travarsa/pages/bookings.php" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>User</th>
                                        <th>Event Name</th>
                                        <th>Date/Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($recent_bookings_result && mysqli_num_rows($recent_bookings_result) > 0): ?>
                                        <?php while ($booking = mysqli_fetch_assoc($recent_bookings_result)): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="bi bi-person-circle text-muted" style="font-size: 1.1rem;"></i>
                                                        <span><?php echo htmlspecialchars($booking['username']); ?></span>
                                                    </div>
                                                </td>
                                                <td><?php echo htmlspecialchars($booking['event_name']); ?></td>
                                                <td class="text-muted"><?php echo htmlspecialchars($booking['booking_date_time']); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">No recent bookings found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent Events List -->
                <div class="col-lg-5">
                    <div class="card p-4 premium-card bg-white h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="fw-bold mb-0">Newly Added Events</h5>
                            <a href="/travarsa/pages/events.php" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="list-group list-group-flush">
                            <?php if ($recent_events_result && mysqli_num_rows($recent_events_result) > 0): ?>
                                <?php while ($event = mysqli_fetch_assoc($recent_events_result)): ?>
                                    <div class="list-group-item px-0 py-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($event['name']); ?></h6>
                                                <span class="text-muted" style="font-size: 0.85rem;">
                                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i><?php echo htmlspecialchars($event['location']); ?>
                                                </span>
                                            </div>
                                            <span class="badge bg-light text-dark rounded-pill"><?php echo htmlspecialchars($event['date']); ?></span>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p class="text-center text-muted py-4">No upcoming events found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>    
    </div>

</div>

<!-- Bootstrap 5 JavaScript Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>