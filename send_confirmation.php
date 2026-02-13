<?php
function sendBookingConfirmation($email, $bookingDetails) {
    $to = $email;
    $subject = "Booking Confirmation - Nepal Bus Reservation";
    $message = "
    <html>
    <body>
        <h2>Booking Confirmed!</h2>
        <p>Your bus ticket has been booked successfully.</p>
        <table border='1'>
            <tr><td>Booking ID:</td><td>{$bookingDetails['id']}</td></tr>
            <tr><td>Name:</td><td>{$bookingDetails['name']}</td></tr>
            <tr><td>Route:</td><td>{$bookingDetails['route']}</td></tr>
            <tr><td>Seat:</td><td>{$bookingDetails['seat']}</td></tr>
        </table>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    
    // In production, use PHPMailer or similar library
    // mail($to, $subject, $message, $headers);
    
    // For demo, save to file
    file_put_contents("emails/{$email}_booking.html", $message);
}
?>