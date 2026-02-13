<?php
session_start();
include 'config.php';

/* ---------------- SEARCH FILTERS ---------------- */
$search_type     = isset($_GET['type']) ? mysqli_real_escape_string($conn, $_GET['type']) : '';
$search_capacity = isset($_GET['capacity']) ? intval($_GET['capacity']) : 0;
$search_keyword  = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';

$query = "SELECT * FROM buses WHERE 1=1";

if (!empty($search_type) && $search_type !== 'all') {
    $query .= " AND type LIKE '%$search_type%'";
}
if ($search_capacity > 0) {
    $query .= " AND capacity >= $search_capacity";
}
if (!empty($search_keyword)) {
    $query .= " AND (bus_number LIKE '%$search_keyword%' OR type LIKE '%$search_keyword%')";
}

$query .= " ORDER BY type, capacity DESC";
$buses = mysqli_query($conn, $query);
$total_buses = mysqli_num_rows($buses);

/* ---------------- STATISTICS ---------------- */
$stats = [];
$stats['total']   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM buses"))['c'];
$stats['ac']      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM buses WHERE type LIKE '%AC%'"))['c'];
$stats['non_ac']  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM buses WHERE type NOT LIKE '%AC%'"))['c'];
$stats['sleeper'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM buses WHERE type LIKE '%Sleeper%'"))['c'];
$stats['deluxe']  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM buses WHERE type LIKE '%Deluxe%'"))['c'];

$totalSeats = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(capacity) total FROM buses")
)['total'];

/* ---------------- BUS TYPES ---------------- */
$bus_types = mysqli_query($conn, "SELECT DISTINCT type FROM buses ORDER BY type");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Available Buses</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
.bus-card{border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,.1);cursor:pointer}
.bus-card:hover{transform:translateY(-5px)}
.bus-header{color:#fff;text-align:center;padding:20px}
.bus-image{font-size:3rem}
.capacity{font-size:1.1rem;font-weight:bold}
.available{color:green;font-weight:bold}
</style>
</head>

<body>

<div class="container mt-4">

<h2><i class="fas fa-bus"></i> Available Buses</h2>

<!-- STATS -->
<div class="row text-center my-4">
    <div class="col">Total: <?= $stats['total'] ?></div>
    <div class="col">AC: <?= $stats['ac'] ?></div>
    <div class="col">Non-AC: <?= $stats['non_ac'] ?></div>
    <div class="col">Sleeper: <?= $stats['sleeper'] ?></div>
    <div class="col">Deluxe: <?= $stats['deluxe'] ?></div>
    <div class="col">Seats: <?= $totalSeats ?></div>
</div>

<!-- FILTER -->
<form class="row g-3 mb-4">
    <div class="col-md-3">
        <select name="type" class="form-select">
            <option value="all">All Types</option>
            <?php while($t=mysqli_fetch_assoc($bus_types)): ?>
                <option value="<?= $t['type'] ?>" <?= $search_type==$t['type']?'selected':'' ?>>
                    <?= $t['type'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-3">
        <select name="capacity" class="form-select">
            <option value="">Any Capacity</option>
            <option value="20">20+</option>
            <option value="30">30+</option>
            <option value="40">40+</option>
            <option value="50">50</option>
        </select>
    </div>

    <div class="col-md-4">
        <input type="text" name="keyword" value="<?= htmlspecialchars($search_keyword) ?>"
               class="form-control" placeholder="Bus number or type">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Search</button>
    </div>
</form>

<!-- BUS LIST -->
<div class="row">
<?php if($total_buses>0): ?>
<?php while($bus=mysqli_fetch_assoc($buses)): 

$type = strtolower($bus['type']);
$color = '#0d6efd';
if(strpos($type,'sleeper')!==false) $color='#198754';
if(strpos($type,'deluxe')!==false)  $color='#ffc107';
if(strpos($type,'non')!==false)     $color='#6c757d';

$routes = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(DISTINCT route_id) c FROM bookings WHERE bus_id={$bus['id']}")
)['c'];

$features = getBusFeatures($bus['type']);
?>

<div class="col-md-4 mb-4">
<div class="bus-card">
    <div class="bus-header" style="background:<?= $color ?>">
        <div class="bus-image"><i class="fas fa-bus"></i></div>
        <h4><?= $bus['bus_number'] ?></h4>
        <small><?= $bus['type'] ?></small>
    </div>

    <div class="p-3">
        <p class="capacity"><i class="fas fa-users"></i> <?= $bus['capacity'] ?> Seats</p>
        <p class="available"><i class="fas fa-circle"></i> Available</p>
        <small><?= $routes ?> Routes</small>

        <ul class="mt-2">
            <?php foreach($features as $f): ?>
                <li><?= $f ?></li>
            <?php endforeach; ?>
        </ul>

        <button onclick="showBusSchedule(<?= $bus['id'] ?>)" class="btn btn-secondary w-100">
            View Schedule
        </button>
    </div>
</div>
</div>

<?php endwhile; ?>
<?php else: ?>
<p class="text-center text-muted">No buses found</p>
<?php endif; ?>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function showBusSchedule(id){
    window.location='get_bus_schedule.php?id='+id;
}
</script>

</body>
</html>

<?php
/* -------- BUS FEATURES -------- */
function getBusFeatures($type){
    $t = strtolower($type);

    if(strpos($t,'sleeper')!==false && strpos($t,'ac')!==false)
        return ['Bunk Bed','AC','WiFi','Charging','Blanket'];

    if(strpos($t,'ac')!==false)
        return ['AC','Recliner Seats','Charging','TV'];

    if(strpos($t,'deluxe')!==false)
        return ['Push-back Seats','TV','Charging'];

    return ['Comfortable Seats','Safe Travel'];
}
?>
