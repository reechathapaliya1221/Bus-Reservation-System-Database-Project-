
<?php
session_start();  
include 'config.php';


// Get statistics
$stats = [];
$stats['total_buses'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM buses"))['count'];
$stats['total_routes'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM routes"))['count'];
$stats['total_bookings'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings"))['count'];
$stats['total_customers'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM customers"))['count'];

// Get popular routes
// $popular_routes = mysqli_query($conn, "
//     SELECT r.from_city, r.to_city, COUNT(bk.id) as bookings_count 
//     FROM routes r 
//     LEFT JOIN bookings bk ON r.id = bk.route_id 
//     GROUP BY r.id 
//     ORDER BY bookings_count DESC 
//     LIMIT 5
// ");

// Get recent bookings
$recent_bookings = mysqli_query($conn, "
    SELECT c.name, b.bus_number, r.from_city, r.to_city, bk.booking_date 
    FROM bookings bk 
    JOIN customers c ON bk.customer_id = c.id 
    JOIN buses b ON bk.bus_id = b.id 
    JOIN routes r ON bk.route_id = r.id 
    ORDER BY bk.booking_date DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nepal Bus Reservation System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #DC143C;
            --secondary-color: #003893;
            --accent-color: #FFFFFF;
        }
        .nepal-flag-header {
            background: linear-gradient(to right, var(--primary-color) 33%, var(--secondary-color) 33%, var(--secondary-color) 66%, var(--accent-color) 66%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
        }
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .booking-card {
            border-left: 4px solid var(--primary-color);
            margin-bottom: 10px;
        }
        .quick-action-btn {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            text-align: center;
            transition: all 0.3s;
        }
        .quick-action-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 24px;
        }
    </style>
</head>
<body>
    <!-- Header -->
   <div class="nepal-flag-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-bus"></i> Nepal Bus Reservation System</h1>
                <p class="lead mb-0">सहज, छिटो र विश्वसनीय बस आरक्षण सेवा</p>
            </div>
            <div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span class="text-white me-3">
                        <i class="fas fa-user"></i> <?= $_SESSION['user_name'] ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="register.php" class="btn btn-light">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                    <a class="nav-link text-white" href="browse_routes.php">
    <i class="fas fa-route"></i> Browse Routes
</a>
                <?php endif; ?>
            </div>
        </div>
    </div>


</div>
    <div class="container">
        <!-- Quick Stats -->
        <div class="row mb-5">
            <div class="col-md-3">
                <div class="stat-card bg-primary text-white">
                    <i class="fas fa-bus"></i>
                    <h3><?= $stats['total_buses'] ?></h3>
                    <p class="mb-0">Total Buses</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-success text-white">
                    <i class="fas fa-route"></i>
                    <h3><?= $stats['total_routes'] ?></h3>
                    <p class="mb-0">Active Routes</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-warning text-dark">
                    <i class="fas fa-ticket-alt"></i>
                    <h3><?= $stats['total_bookings'] ?></h3>
                    <p class="mb-0">Total Bookings</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-info text-white">
                    <i class="fas fa-users"></i>
                    <h3><?= $stats['total_customers'] ?></h3>
                    <p class="mb-0">Happy Customers</p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Left Column: Quick Actions -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="book.php" class="d-block quick-action-btn bg-success text-white">
                            <i class="fas fa-plus-circle fa-2x mb-2"></i>
                            <h5>Book New Ticket</h5>
                            <small>Reserve your seat now</small>
                        </a>
                        
                        <a href="view_bookings.php" class="d-block quick-action-btn bg-info text-white">
                            <i class="fas fa-list fa-2x mb-2"></i>
                            <h5>View My Bookings</h5>
                            <small>Check booking history</small>
                        </a>
                        
                      

<a href="available_bus.php" class="d-block quick-action-btn" style="background: #17a2b8; color: white;">
    <i class="fas fa-bus fa-2x mb-2"></i>
    <h5>Available Buses</h5>
    <small>View our bus fleet</small>
</a>
                        <a href="browse_routes.php" class="d-block quick-action-btn bg-info text-white">
    <i class="fas fa-route fa-2x mb-2"></i>
    <h5>Browse Routes</h5>
    <small>Explore all destinations</small>
</a>
                    </div>
                </div>

              
            </div> 

            <!-- Middle Column: Recent Bookings -->
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-history"></i> Recent Bookings</h5>
                    </div>
                    <div class="card-body">
                        <?php if(mysqli_num_rows($recent_bookings) > 0): ?>
                            <?php while($booking = mysqli_fetch_assoc($recent_bookings)): ?>
                                <div class="booking-card p-3 bg-light mb-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <h6 class="mb-1"><?= htmlspecialchars($booking['name']) ?></h6>
                                            <p class="mb-1">
                                                <i class="fas fa-route text-primary"></i>
                                                <?= $booking['from_city'] ?> → <?= $booking['to_city'] ?>
                                            </p>
                                            <p class="mb-0 text-muted">
                                                <i class="fas fa-bus text-secondary"></i> <?= $booking['bus_number'] ?>
                                            </p>
                                        </div>
                                        <div class="col-4 text-end">
                                            <small class="text-muted">
                                                <i class="far fa-clock"></i> 
                                                <?= date('M d, H:i', strtotime($booking['booking_date'])) ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No bookings yet. Be the first to book!</p>
                                <a href="book.php" class="btn btn-primary">Book Now</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Features Section -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="text-center p-3 border rounded">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h5>Safe Travel</h5>
                            <p class="small text-muted">COVID-19 safety protocols followed</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-center p-3 border rounded">
                            <div class="feature-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h5>24/7 Support</h5>
                            <p class="small text-muted">Customer support available</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: System Info -->
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> System Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-circle text-success"></i>
                            <strong> Database:</strong> Connected
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-circle text-success"></i>
                            <strong> Server:</strong> Online
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-circle text-success"></i>
                            <strong> Bookings:</strong> Open
                        </div>
                        <hr>
                        <p class="small text-muted">
                            <i class="far fa-clock"></i> Last updated: 
                            <?= date('h:i A') ?>
                        </p>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-link"></i> Quick Links</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <a href="contact.php" class="text-decoration-none">
                                    <i class="fas fa-envelope text-primary"></i> Contact Us
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="about.php" class="text-decoration-none">
                                    <i class="fas fa-info text-success"></i> About System
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="faq.php" class="text-decoration-none">
                                    <i class="fas fa-question-circle text-warning"></i> FAQ
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="terms.php" class="text-decoration-none">
                                    <i class="fas fa-file-contract text-danger"></i> Terms
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="mt-5 pt-4 border-top">
            <div class="row">
                <div class="col-md-6">
                    <h5>Nepal Bus Reservation</h5>
                    <p class="text-muted">Making travel across Nepal easier since 2024</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="text-muted">
                        <i class="fas fa-phone"></i> 01-1234567 | 
                        <i class="fas fa-envelope"></i> info@busnepal.com
                    </p>
                </div>
            </div>
            <div class="text-center mt-3">
                <p class="text-muted small">© 2024 Nepal Bus Reservation System. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-refresh stats every 30 seconds
        setInterval(function() {
            fetch('get_stats.php')
                .then(response => response.json())
                .then(data => {
                    document.querySelectorAll('.stat-card h3')[0].textContent = data.total_buses;
                    document.querySelectorAll('.stat-card h3')[1].textContent = data.total_routes;
                    document.querySelectorAll('.stat-card h3')[2].textContent = data.total_bookings;
                    document.querySelectorAll('.stat-card h3')[3].textContent = data.total_customers;
                });
        }, 30000);

        // Add animation to stat cards
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 8px 15px rgba(0,0,0,0.2)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.boxShadow = '0 4px 6px rgba(0,0,0,0.1)';
            });
        });
      

    </script>
</body>
</html>