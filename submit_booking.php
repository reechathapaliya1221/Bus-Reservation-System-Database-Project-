<?php
include 'config.php';

$name = $_POST['name'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$route_id = $_POST['route_id'];
$bus_id = $_POST['bus_id'];
$seat_no = $_POST['seat_no'];

// Check if seat is already booked
$check = $conn->query("SELECT * FROM bookings WHERE bus_id=$bus_id AND seat_no=$seat_no AND route_id=$route_id");
if($check->num_rows > 0){
    die("Seat already booked! <a href='book.php'>Go back</a>");
}

// Insert customer
$conn->query("INSERT INTO customers (name,email,mobile) VALUES ('$name','$email','$mobile')");
$customer_id = $conn->insert_id;

// Insert booking
$conn->query("INSERT INTO bookings (customer_id,bus_id,route_id,seat_no) VALUES ($customer_id,$bus_id,$route_id,$seat_no)");

echo "Booking Successful! <a href='index.php'>Home</a>";
?>
