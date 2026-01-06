<?php
include 'db.php';

$customer_id = $_POST['customer_id'];       // from hidden field or session
$destination_id = $_POST['destination_id'];
$date = $_POST['date'];
$number_of_people = $_POST['number_of_people'];
$transport_id = 0; // will be updated later after transport selection

$stmt = $conn->prepare("INSERT INTO bookings (CustomerID, DestinationID, TransportID, Date, NumberOfPeople) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iiisi", $customer_id, $destination_id, $transport_id, $date, $number_of_people);
$stmt->execute();

if($stmt->affected_rows > 0){
    echo "Booking successful! <a href='booking.php'>Book another</a>";
} else {
    echo "Error in booking!";
}
?>
