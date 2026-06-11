<?php
require_once '../../config/cors.php';
require_once '../../config/Database.php';

header("Content-Type: application/json; charset=UTF-8");

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->chef_id) && !empty($data->user_id) && !empty($data->date) && !empty($data->location) && !empty($data->dish)) {
    $order_date = date('Y-m-d');
    $status = 'Requested';
    $f_submit = '0';
    
    $query = "INSERT INTO book1 SET order_date=:order_date, chef_id=:chef_id, user_id=:user_id, phno=:phno, people=:people, date=:date, location=:location, dish=:dish, status=:status, f_submit=:f_submit";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':order_date', $order_date);
    $stmt->bindParam(':chef_id', $data->chef_id);
    $stmt->bindParam(':user_id', $data->user_id);
    $stmt->bindParam(':phno', $data->phno);
    $stmt->bindParam(':people', $data->people);
    $stmt->bindParam(':date', $data->date);
    $stmt->bindParam(':location', $data->location);
    $stmt->bindParam(':dish', $data->dish);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':f_submit', $f_submit);
    
    if($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array("message" => "Booking request submitted successfully."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to submit booking."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data for booking."));
}
?>
