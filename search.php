<?php
include 'config.php';

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$date = $_GET['date'] ?? '';

$query = "SELECT * FROM routes WHERE 1=1";
if($from) $query .= " AND from_city LIKE '%$from%'";
if($to) $query .= " AND to_city LIKE '%$to%'";
if($date) $query .= " AND journey_date = '$date'";

$routes = mysqli_query($conn, $query . " ORDER BY journey_date");
?>
<!-- HTML form for search -->
<form method="GET" class="row g-3 mb-4 p-3 bg-light rounded">
    <div class="col-md-3">
        <input type="text" name="from" class="form-control" placeholder="From City" value="<?= $from ?>">
    </div>
    <div class="col-md-3">
        <input type="text" name="to" class="form-control" placeholder="To City" value="<?= $to ?>">
    </div>
    <div class="col-md-3">
        <input type="date" name="date" class="form-control" value="<?= $date ?>">
    </div>
    <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-search"></i> Search Routes
        </button>
    </div>
</form>