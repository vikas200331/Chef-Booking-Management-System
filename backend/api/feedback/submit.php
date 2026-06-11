<?php
require_once '../../config/cors.php';
require_once '../../config/Database.php';

header("Content-Type: application/json; charset=UTF-8");

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->chef_id) && !empty($data->user_id) && !empty($data->ratings) && !empty($data->booking_id)) {
    $satisfy = isset($data->satisfy) ? $data->satisfy : 'yes';
    $suggession = isset($data->suggession) ? $data->suggession : '';
    
    $query = "INSERT INTO feedback SET chef_id=:chef_id, user_id=:user_id, satisfy=:satisfy, suggession=:suggession, ratings=:ratings";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':chef_id', $data->chef_id);
    $stmt->bindParam(':user_id', $data->user_id);
    $stmt->bindParam(':satisfy', $satisfy);
    $stmt->bindParam(':suggession', $suggession);
    $stmt->bindParam(':ratings', $data->ratings);
    
    if($stmt->execute()) {
        // Also update the booking f_submit flag
        $updateQuery = "UPDATE book1 SET f_submit='1' WHERE id=:booking_id";
        $updateStmt = $db->prepare($updateQuery);
        $updateStmt->bindParam(':booking_id', $data->booking_id);
        $updateStmt->execute();

        http_response_code(201);
        echo json_encode(array("message" => "Feedback submitted successfully."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to submit feedback."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data for feedback."));
}
?>
