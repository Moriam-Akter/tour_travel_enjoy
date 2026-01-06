<?php
include 'db.php';

if(isset($_POST['destination_id'])){
    $destination_id = intval($_POST['destination_id']);

    $stmt = $conn->prepare("SELECT Duration, BasePrice FROM Destination WHERE DestinationID = ?");
    $stmt->bind_param("i", $destination_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()){
        echo json_encode($row); // returns Duration and BasePrice
    } else {
        echo json_encode(['Duration' => '--', 'BasePrice' => '--']);
    }
}
?>


