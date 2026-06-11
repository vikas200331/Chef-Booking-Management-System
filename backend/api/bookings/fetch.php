<?php
require_once '../../config/cors.php';
require_once '../../config/Database.php';

header("Content-Type: application/json; charset=UTF-8");

$database = new Database();
$db = $database->getConnection();

$role = isset($_GET['role']) ? $_GET['role'] : '';
$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($role === 'user') {
    $query = "SELECT b.*, c.name as chef_name, c.cateringname FROM book1 b LEFT JOIN chef c ON b.chef_id = c.phno WHERE b.user_id = :id ORDER BY b.id DESC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
} else if ($role === 'chef') {
    $query = "SELECT b.*, u.name as user_name FROM book1 b LEFT JOIN user u ON b.user_id = u.email WHERE b.chef_id = :id ORDER BY b.id DESC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
} else if ($role === 'admin') {
    $query = "SELECT b.*, c.name as chef_name, u.name as user_name FROM book1 b LEFT JOIN chef c ON b.chef_id = c.phno LEFT JOIN user u ON b.user_id = u.email ORDER BY b.id DESC";
    $stmt = $db->prepare($query);
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid role for fetching bookings."));
    exit();
}

$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($bookings);
?>
