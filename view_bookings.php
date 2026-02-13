<?php
include 'config.php';
$result = $conn->query("
SELECT c.name, c.email, c.mobile, b.bus_number, r.from_city, r.to_city, r.journey_date, r.journey_time, bk.seat_no, bk.booking_date
FROM bookings bk
JOIN customers c ON bk.customer_id = c.id
JOIN buses b ON bk.bus_id = b.id
JOIN routes r ON bk.route_id = r.id
");
?>
<!DOCTYPE html>
<html>
<head>
<title>All Bookings</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
<h2>All Bookings</h2>
<table class="table table-bordered">
<tr>
<th>Name</th><th>Email</th><th>Mobile</th><th>Bus</th><th>Route</th><th>Date/Time</th><th>Seat</th><th>Booking Date</th>
</tr>
<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['mobile'] ?></td>
<td><?= $row['bus_number'] ?></td>
<td><?= $row['from_city']." → ".$row['to_city'] ?></td>
<td><?= $row['journey_date']." ".$row['journey_time'] ?></td>
<td><?= $row['seat_no'] ?></td>
<td><?= $row['booking_date'] ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>
