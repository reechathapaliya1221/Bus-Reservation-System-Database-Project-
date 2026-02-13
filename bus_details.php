<?php
include 'config.php';

if(isset($_GET['id'])) {
    $bus_id = intval($_GET['id']);
    
    $query = "SELECT b.*, 
                     (SELECT COUNT(*) FROM bookings WHERE bus_id = b.id) as total_bookings,
                     (SELECT COUNT(DISTINCT route_id) FROM bookings WHERE bus_id = b.id) as routes_served
              FROM buses b WHERE b.id = $bus_id";
    
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) > 0) {
        $bus = mysqli_fetch_assoc($bus);
        $features = getBusFeatures($bus['type']);
        
        echo '
        <div class="row">
            <div class="col-md-4">
                <div class="text-center mb-4">
                    <div style="font-size: 5rem; color: #0d6efd;">
                        <i class="fas fa-bus"></i>
                    </div>
                    <h3>'.$bus['bus_number'].'</h3>
                    <h5 class="text-primary">'.$bus['type'].'</h5>
                </div>
                
                <div class="card mb-3">
                    <div class="card-body">
                        <h6>Bus Statistics</h6>
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="display-6">'.$bus['capacity'].'</div>
                                <small class="text-muted">Seats</small>
                            </div>
                            <div class="col-6">
                                <div class="display-6">'.$bus['total_bookings'].'</div>
                                <small class="text-muted">Bookings</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <h5>Features & Amenities</h5>
                <div class="row mb-4">';
                
                foreach($features as $feature) {
                    echo '
                    <div class="col-md-6 mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        '.$feature.'
                    </div>';
                }
                
                echo '
                </div>
                
                <h5>Bus Information</h5>
                <table class="table table-sm">
                    <tr>
                        <th width="40%">Bus Number:</th>
                        <td>'.$bus['bus_number'].'</td>
                    </tr>
                    <tr>
                        <th>Bus Type:</th>
                        <td>'.$bus['type'].'</td>
                    </tr>
                    <tr>
                        <th>Seating Capacity:</th>
                        <td>'.$bus['capacity'].' seats</td>
                    </tr>
                    <tr>
                        <th>Routes Served:</th>
                        <td>'.$bus['routes_served'].' different routes</td>
                    </tr>
                    <tr>
                        <th>Total Bookings:</th>
                        <td>'.$bus['total_bookings'].' tickets sold</td>
                    </tr>
                    <tr>
                        <th>Availability:</th>
                        <td><span class="badge bg-success">Active Service</span></td>
                    </tr>
                </table>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    This bus is currently in service and available for booking on multiple routes.
                </div>
            </div>
        </div>';
    } else {
        echo '<div class="alert alert-warning">Bus details not found.</div>';
    }
}
?>