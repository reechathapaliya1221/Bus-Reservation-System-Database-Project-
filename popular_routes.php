<?php
// popular_routes.php - Component for popular routes
include 'config.php';

function getPopularRoutes($conn, $limit = 5) {
    $query = "
        SELECT r.id, r.from_city, r.to_city, r.fare, 
               COUNT(bk.id) as booking_count,
               DATE_FORMAT(r.journey_date, '%b %d') as formatted_date
        FROM routes r
        LEFT JOIN bookings bk ON r.id = bk.route_id
        GROUP BY r.id
        ORDER BY booking_count DESC
        LIMIT $limit
    ";
    
    $result = mysqli_query($conn, $query);
    $routes = [];
    
    if($result && mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $routes[] = $row;
        }
    }
    
    return $routes;
}

$popular_routes = getPopularRoutes($conn, 5);
?>