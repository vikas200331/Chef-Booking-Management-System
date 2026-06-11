<?php
require_once '../../config/cors.php';
require_once '../../config/Database.php';

header("Content-Type: application/json; charset=UTF-8");

$database = new Database();
$db = $database->getConnection();

$role = isset($_GET['role']) ? $_GET['role'] : '';
$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($role === 'chef') {
    $query = "SELECT f.*, u.name as user_name FROM feedback f LEFT JOIN user u ON f.user_id = u.email WHERE f.chef_id = :id ORDER BY f.ratings DESC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
} else if ($role === 'admin') {
    $query = "SELECT f.*, u.name as user_name, c.name as chef_name, c.cateringname FROM feedback f LEFT JOIN user u ON f.user_id = u.email LEFT JOIN chef c ON f.chef_id = c.phno";
    $stmt = $db->prepare($query);
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid role for fetching feedback."));
    exit();
}

$stmt->execute();
$feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($feedback);
?>
