<?php
require_once '../../config/cors.php';
require_once '../../config/Database.php';

header("Content-Type: application/json; charset=UTF-8");

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id) && !empty($data->status)) {
    $id = $data->id;
    $status = $data->status;

    $query = "UPDATE book1 SET status = :status WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $id);

    if($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array("message" => "Booking status updated."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to update booking status."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data. Provide id and status."));
}
?>
