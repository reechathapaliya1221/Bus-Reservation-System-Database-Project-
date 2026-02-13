<?php
include 'config.php';

if(isset($_GET['id'])) {
    $route_id = intval($_GET['id']);
    
    $query = "SELECT r.*, 
                     (SELECT COUNT(*) FROM bookings WHERE route_id = r.id) as booked_seats,
                     (SELECT GROUP_CONCAT(DISTINCT bus_number) FROM buses b 
                      JOIN bookings bk ON b.id = bk.bus_id WHERE bk.route_id = r.id) as available_buses
              FROM routes r WHERE r.id = $route_id";
    
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) > 0) {
        $route = mysqli_fetch_assoc($result);
        $total_seats = 50; // Assuming 50 seats per bus
        $available_seats = $total_seats - $route['booked_seats'];
        $percentage = ($available_seats / $total_seats) * 100;
        
        // Format date and time
        $date = date('l, F d, Y', strtotime($route['journey_date']));
        $time = date('h:i A', strtotime($route['journey_time']));
        
        echo '
        <div class="row">
            <div class="col-md-6">
                <h5>Route Information</h5>
                <table class="table table-sm">
                    <tr>
                        <th>From:</th>
                        <td>'.htmlspecialchars($route['from_city']).'</td>
                    </tr>
                    <tr>
                        <th>To:</th>
                        <td>'.htmlspecialchars($route['to_city']).'</td>
                    </tr>
                    <tr>
                        <th>Date:</th>
                        <td>'.$date.'</td>
                    </tr>
                    <tr>
                        <th>Time:</th>
                        <td>'.$time.'</td>
                    </tr>
                    <tr>
                        <th>Fare:</th>
                        <td class="text-success fw-bold">Rs. '.number_format($route['fare']).'</td>
                    </tr>
                </table>
            </div>
            
            <div class="col-md-6">
                <h5>Availability</h5>
                <div class="mb-3">
                    <strong>Seats Available:</strong> '.$available_seats.' / '.$total_seats.'<br>
                    <div class="progress mt-2" style="height: 10px;">
                        <div class="progress-bar '.($percentage > 30 ? 'bg-success' : 'bg-danger').'" 
                             style="width: '.$percentage.'%"></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <strong>Available Buses:</strong><br>
                    '.($route['available_buses'] ? str_replace(',', '<br>', $route['available_buses']) : 'Multiple buses available').'
                </div>
                
                <div class="alert alert-info small">
                    <i class="fas fa-info-circle"></i>
                    Booking can be done up to 2 hours before departure.
                </div>
            </div>
        </div>
        
        <div class="mt-3">
            <h6>Travel Information:</h6>
            <ul class="small">
                <li>Please arrive at the bus park 30 minutes before departure</li>
                <li>Carry a valid photo ID for verification</li>
                <li>Luggage allowance: 15kg per passenger</li>
                <li>Cancellation allowed up to 6 hours before departure</li>
            </ul>
        </div>';
    } else {
        echo '<div class="alert alert-warning">Route details not found.</div>';
    }
}
?>