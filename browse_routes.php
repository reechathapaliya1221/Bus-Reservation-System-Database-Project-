<?php
session_start();
include 'config.php';

// Handle search filters
$search_from = isset($_GET['from']) ? mysqli_real_escape_string($conn, $_GET['from']) : '';
$search_to = isset($_GET['to']) ? mysqli_real_escape_string($conn, $_GET['to']) : '';
$search_date = isset($_GET['date']) ? $_GET['date'] : '';

// Build query with filters
$query = "SELECT * FROM routes WHERE 1=1";
if (!empty($search_from)) {
    $query .= " AND from_city LIKE '%$search_from%'";
}
if (!empty($search_to)) {
    $query .= " AND to_city LIKE '%$search_to%'";
}
if (!empty($search_date)) {
    $query .= " AND journey_date = '$search_date'";
}
$query .= " ORDER BY journey_date, journey_time";

$routes = mysqli_query($conn, $query);
$total_routes = mysqli_num_rows($routes);

// Get distinct cities for dropdowns
$from_cities = mysqli_query($conn, "SELECT DISTINCT from_city FROM routes ORDER BY from_city");
$to_cities = mysqli_query($conn, "SELECT DISTINCT to_city FROM routes ORDER BY to_city");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Routes - Nepal Bus Reservation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #DC143C;
            --secondary-color: #003893;
        }
        .route-card {
            border-left: 4px solid var(--primary-color);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
        }
        .route-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .route-city {
            font-weight: bold;
            color: var(--primary-color);
        }
        .route-arrow {
            color: var(--secondary-color);
            margin: 0 10px;
        }
        .fare-badge {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            font-size: 1.2rem;
            padding: 8px 15px;
        }
        .search-box {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .filter-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
        }
        .filter-btn:hover {
            background: var(--secondary-color);
        }
        .route-date {
            background: #f8f9fa;
            padding: 5px 10px;
            border-radius: 5px;
            display: inline-block;
        }
        .available-seats {
            font-size: 0.9rem;
            color: #28a745;
        }
        .no-routes {
            text-align: center;
            padding: 50px 20px;
        }
        .no-routes-icon {
            font-size: 4rem;
            color: #6c757d;
            margin-bottom: 20px;
        }
        .sort-options {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(to right, var(--primary-color), var(--secondary-color));">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-bus"></i> Nepal Bus
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="index.php">
                    <i class="fas fa-home"></i> Home
                </a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a class="nav-link text-white" href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                <?php else: ?>
                    <a class="nav-link text-white" href="login.php">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-md-8">
                <h1><i class="fas fa-route"></i> Browse Bus Routes</h1>
                <p class="text-muted">Find and book your preferred bus route across Nepal</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="book.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-ticket-alt"></i> Book Ticket
                </a>
            </div>
        </div>

        <!-- Search Filters -->
        <div class="search-box">
            <h4><i class="fas fa-search"></i> Search Routes</h4>
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">From City</label>
                    <select name="from" class="form-select">
                        <option value="">All Cities</option>
                        <?php while($city = mysqli_fetch_assoc($from_cities)): ?>
                            <option value="<?= $city['from_city'] ?>" <?= $search_from == $city['from_city'] ? 'selected' : '' ?>>
                                <?= $city['from_city'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">To City</label>
                    <select name="to" class="form-select">
                        <option value="">All Cities</option>
                        <?php 
                        mysqli_data_seek($to_cities, 0);
                        while($city = mysqli_fetch_assoc($to_cities)): 
                        ?>
                            <option value="<?= $city['to_city'] ?>" <?= $search_to == $city['to_city'] ? 'selected' : '' ?>>
                                <?= $city['to_city'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Journey Date</label>
                    <input type="date" name="date" class="form-control" 
                           value="<?= $search_date ?>" 
                           min="<?= date('Y-m-d') ?>">
                </div>
                
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn filter-btn w-100">
                        <i class="fas fa-filter"></i> Filter Routes
                    </button>
                </div>
            </form>
            
            <?php if(!empty($search_from) || !empty($search_to) || !empty($search_date)): ?>
                <div class="mt-3">
                    <a href="browse_routes.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                    <span class="ms-3 text-muted">
                        <?= $total_routes ?> route(s) found
                    </span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sort Options -->
        <div class="sort-options">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">
                        <i class="fas fa-route text-primary"></i> 
                        Available Routes 
                        <span class="badge bg-primary"><?= $total_routes ?></span>
                    </h5>
                </div>
                <div class="col-md-6 text-end">
                    <div class="btn-group">
                        <button class="btn btn-outline-primary active" onclick="sortRoutes('date')">
                            <i class="fas fa-calendar"></i> By Date
                        </button>
                        <button class="btn btn-outline-primary" onclick="sortRoutes('fare')">
                            <i class="fas fa-tag"></i> By Fare
                        </button>
                        <button class="btn btn-outline-primary" onclick="sortRoutes('time')">
                            <i class="fas fa-clock"></i> By Time
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Routes List -->
        <?php if($total_routes > 0): ?>
            <div class="row" id="routesContainer">
                <?php while($route = mysqli_fetch_assoc($routes)): 
                    // Calculate available seats (example: 50 total seats - booked seats)
                    $route_id = $route['id'];
                    $booked_seats = mysqli_fetch_assoc(mysqli_query($conn, 
                        "SELECT COUNT(*) as booked FROM bookings WHERE route_id = $route_id"))['booked'];
                    $available_seats = 50 - $booked_seats; // Assuming 50 seats per bus
                    
                    // Format date and time
                    $journey_date = date('D, M d, Y', strtotime($route['journey_date']));
                    $journey_time = date('h:i A', strtotime($route['journey_time']));
                    $duration = calculateDuration($route['from_city'], $route['to_city']);
                ?>
                    <div class="col-md-6 mb-3 route-item" 
                         data-date="<?= $route['journey_date'] ?>" 
                         data-fare="<?= $route['fare'] ?>" 
                         data-time="<?= $route['journey_time'] ?>">
                        <div class="card route-card h-100">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center mb-3">
                                            <span class="route-city"><?= $route['from_city'] ?></span>
                                            <span class="route-arrow">
                                                <i class="fas fa-arrow-right"></i>
                                            </span>
                                            <span class="route-city"><?= $route['to_city'] ?></span>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <i class="far fa-calendar text-muted me-2"></i>
                                            <span class="route-date"><?= $journey_date ?></span>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <i class="far fa-clock text-muted me-2"></i>
                                            <span class="fw-bold"><?= $journey_time ?></span>
                                            <span class="text-muted ms-2">
                                                <i class="fas fa-hourglass-half"></i> ~<?= $duration ?>
                                            </span>
                                        </div>
                                        
                                        <div class="available-seats">
                                            <i class="fas fa-chair"></i> 
                                            <span class="fw-bold <?= $available_seats < 10 ? 'text-danger' : 'text-success' ?>">
                                                <?= $available_seats ?> seats available
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 text-end d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="fare-badge badge rounded-pill mb-3">
                                                Rs. <?= number_format($route['fare']) ?>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-auto">
                                            <?php if(isset($_SESSION['user_id'])): ?>
                                                <a href="book.php?route_id=<?= $route['id'] ?>" 
                                                   class="btn btn-primary w-100">
                                                    <i class="fas fa-ticket-alt"></i> Book Now
                                                </a>
                                            <?php else: ?>
                                                <a href="login.php?redirect=book.php?route_id=<?= $route['id'] ?>" 
                                                   class="btn btn-outline-primary w-100">
                                                    <i class="fas fa-sign-in-alt"></i> Login to Book
                                                </a>
                                            <?php endif; ?>
                                            
                                            <button class="btn btn-sm btn-outline-secondary w-100 mt-2" 
                                                    onclick="showRouteDetails(<?= $route['id'] ?>)">
                                                <i class="fas fa-info-circle"></i> Details
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Additional Info -->
                                <div class="row mt-3 pt-3 border-top">
                                    <div class="col-md-4">
                                        <small class="text-muted">
                                            <i class="fas fa-bus"></i> Multiple buses available
                                        </small>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">
                                            <i class="fas fa-shield-alt"></i> Safe travel ensured
                                        </small>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <small class="text-muted">
                                            Route ID: #<?= str_pad($route['id'], 3, '0', STR_PAD_LEFT) ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-routes">
                <div class="no-routes-icon">
                    <i class="fas fa-route"></i>
                </div>
                <h3>No Routes Found</h3>
                <p class="text-muted mb-4">
                    <?php if(!empty($search_from) || !empty($search_to) || !empty($search_date)): ?>
                        No routes match your search criteria. Try different filters.
                    <?php else: ?>
                        No bus routes are currently available.
                    <?php endif; ?>
                </p>
                <div class="mt-3">
                    <a href="book.php" class="btn btn-primary me-2">
                        <i class="fas fa-plus-circle"></i> Book Custom Route
                    </a>
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Popular Destinations -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-map-marked-alt text-primary"></i> Popular Destinations
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php
                            $popular = mysqli_query($conn, "
                                SELECT from_city, to_city, COUNT(*) as route_count 
                                FROM routes 
                                GROUP BY from_city, to_city 
                                ORDER BY route_count DESC 
                                LIMIT 6
                            ");
                            
                            while($pop = mysqli_fetch_assoc($popular)):
                            ?>
                                <div class="col-md-4 col-lg-2 mb-3">
                                    <div class="text-center p-3 border rounded bg-light-hover">
                                        <div class="h4 mb-2">
                                            <i class="fas fa-city text-primary"></i>
                                        </div>
                                        <h6 class="mb-1"><?= $pop['from_city'] ?></h6>
                                        <div class="small text-muted">
                                            <i class="fas fa-arrow-down"></i>
                                        </div>
                                        <h6 class="mb-0"><?= $pop['to_city'] ?></h6>
                                        <small class="text-muted"><?= $pop['route_count'] ?> routes</small>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="mt-5 pt-4 border-top">
            <div class="row">
                <div class="col-md-6">
                    <h5>Nepal Bus Reservation</h5>
                    <p class="text-muted">Connecting cities across Nepal</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="text-muted">
                        <i class="fas fa-phone"></i> 01-1234567 | 
                        <i class="fas fa-envelope"></i> info@busnepal.com
                    </p>
                </div>
            </div>
        </footer>
    </div>

    <!-- Route Details Modal -->
    <div class="modal fade" id="routeDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Route Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="routeDetailsContent">
                    Loading...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="#" class="btn btn-primary" id="bookThisRoute">Book This Route</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sort routes functionality
        function sortRoutes(type) {
            const container = document.getElementById('routesContainer');
            const routes = Array.from(container.getElementsByClassName('route-item'));
            
            routes.sort((a, b) => {
                if (type === 'date') {
                    return new Date(a.dataset.date) - new Date(b.dataset.date);
                } else if (type === 'fare') {
                    return parseFloat(a.dataset.fare) - parseFloat(b.dataset.fare);
                } else if (type === 'time') {
                    return a.dataset.time.localeCompare(b.dataset.time);
                }
                return 0;
            });
            
            // Clear and re-add sorted routes
            routes.forEach(route => container.appendChild(route));
            
            // Update active button
            document.querySelectorAll('.btn-group .btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Show route details
        function showRouteDetails(routeId) {
            fetch('get_route_details.php?id=' + routeId)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('routeDetailsContent').innerHTML = data;
                    document.getElementById('bookThisRoute').href = 'book.php?route_id=' + routeId;
                    
                    const modal = new bootstrap.Modal(document.getElementById('routeDetailsModal'));
                    modal.show();
                });
        }
        
        // Auto-focus on first filter
        document.querySelector('select[name="from"]').focus();
        
        // Auto-update date input to today
        window.addEventListener('load', function() {
            const dateInput = document.querySelector('input[name="date"]');
            if (!dateInput.value) {
                dateInput.value = new Date().toISOString().split('T')[0];
            }
        });
    </script>
</body>
</html>

<?php
// Helper function to calculate approximate duration
function calculateDuration($from, $to) {
    $durations = [
        'Kathmandu-Pokhara' => '6-7 hours',
        'Kathmandu-Chitwan' => '5-6 hours',
        'Pokhara-Chitwan' => '4-5 hours',
        'Kathmandu-Biratnagar' => '12-14 hours',
        'Kathmandu-Birgunj' => '8-9 hours'
    ];
    
    $key = $from . '-' . $to;
    return isset($durations[$key]) ? $durations[$key] : '5-8 hours';
}
?>