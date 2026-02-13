<?php
include 'config.php';

// Fetch buses and routes
$buses = $conn->query("SELECT * FROM buses");
$routes = $conn->query("SELECT * FROM routes");
?>
<!DOCTYPE html>
<html>
<head>
<title>Book Ticket</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
<h2>Book a Ticket</h2>
<form action="submit_booking.php" method="POST">
    <div class="mb-3">
        <label>Name:</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email:</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Mobile:</label>
        <input type="text" name="mobile" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Route:</label>
        <select name="route_id" class="form-select">
        <?php while($r = $routes->fetch_assoc()) { ?>
            <option value="<?= $r['id'] ?>"><?= $r['from_city']." → ".$r['to_city']." | ".$r['journey_date']." ".$r['journey_time'] ?></option>
        <?php } ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Bus:</label>
        <select name="bus_id" class="form-select">
        <?php while($b = $buses->fetch_assoc()) { ?>
            <option value="<?= $b['id'] ?>"><?= $b['bus_number']." (".$b['type'].")" ?></option>
        <?php } ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Seat Number:</label>
        <input type="number" name="seat_no" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Book Ticket</button>
</form>
</body>
</html>
