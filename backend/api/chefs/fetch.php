<?php
require_once '../../config/cors.php';
require_once '../../config/Database.php';

header("Content-Type: application/json; charset=UTF-8");

$database = new Database();
$db = $database->getConnection();

$status = isset($_GET['status']) ? $_GET['status'] : 'Approved';
$location = isset($_GET['location']) ? $_GET['location'] : '';
$expert_in = isset($_GET['expert_in']) ? $_GET['expert_in'] : '';

$query = "SELECT * FROM chef WHERE status = :status";

if (!empty($location)) {
    $query .= " AND location LIKE :location";
}
if (!empty($expert_in)) {
    $query .= " AND expert_in LIKE :expert_in";
}

$stmt = $db->prepare($query);
$stmt->bindParam(':status', $status);

if (!empty($location)) {
    $loc = "%{$location}%";
    $stmt->bindParam(':location', $loc);
}
if (!empty($expert_in)) {
    $exp = "%{$expert_in}%";
    $stmt->bindParam(':expert_in', $exp);
}

$stmt->execute();
$chefs = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($chefs);
?>
