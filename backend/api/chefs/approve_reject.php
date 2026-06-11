<?php
require_once '../../config/cors.php';
require_once '../../config/Database.php';

header("Content-Type: application/json; charset=UTF-8");

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->phno) && !empty($data->status)) {
    $phno = $data->phno;
    $status = $data->status; // 'Approved' or 'Rejected'

    $query = "UPDATE chef SET status = :status WHERE phno = :phno";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':phno', $phno);

    if($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array("message" => "Chef status updated to " . $status));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to update chef status."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data. Provide phno and status."));
}
?>
