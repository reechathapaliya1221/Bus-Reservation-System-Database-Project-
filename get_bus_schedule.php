<?php
include 'config.php';

if(isset($_GET['id'])) {
    $bus_id = intval($_GET['id']);
    
    echo '<h5>Upcoming Schedule</h5>';
    
    $query = "SELECT r.from_city, r.to_city, r.journey_date, r.journey_time, r.fare,
                     (SELECT COUNT(*) FROM bookings bk WHERE bk.route_id = r.id AND bk.bus_id = $bus_id) as booked_seats
              FROM routes r
              WHERE r.id IN (SELECT DISTINCT route_id FROM bookings WHERE bus_id = $bus_id)
              ORDER BY r.journey_date, r.journey_time";
    
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) > 0) {
        echo '
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Route</th>
                        <th>Fare</th>
                        <th>Available</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>';
        
        while($schedule = mysqli_fetch_assoc($result)) {
            $available_seats = 50 - $schedule['booked_seats'];
            $date = date('M d', strtotime($schedule['journey_date']));
            $time = date('h:i A', strtotime($schedule['journey_time']));
            
            echo '
            <tr>
                <td>'.$date.'</td>
                <td>'.$time.'</td>
                <td>'.$schedule['from_city'].' → '.$schedule['to_city'].'</td>
                <td>Rs. '.number_format($schedule['fare']).'</td>
                <td>
                    <span class="badge '.($available_seats > 10 ? 'bg-success' : 'bg-warning').'">
                        '.$available_seats.' seats
                    </span>
                </td>
                <td>
                    <a href="book.php?bus_id='.$bus_id.'&route='.$schedule['id'].'" class="btn btn-sm btn-primary">
                        Book
                    </a>
                </td>
            </tr>';
        }
        
        echo '
                </tbody>
            </table>
        </div>';
    } else {
        echo '<div class="alert alert-info">No scheduled trips found for this bus.</div>';
    }
}
?>