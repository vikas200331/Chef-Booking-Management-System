<?php
require_once '../../config/cors.php';
require_once '../../config/Database.php';

header("Content-Type: application/json; charset=UTF-8");

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->username) && !empty($data->password) && !empty($data->role)) {
    $username = $data->username;
    $password = $data->password;
    $role = $data->role;

    if ($role === 'admin') {
        $query = "SELECT * FROM admin WHERE username = :username AND password = :password";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(array("message" => "Login successful", "role" => "admin", "user" => array("username" => $username)));
            http_response_code(200);
        } else {
            http_response_code(401);
            echo json_encode(array("message" => "Invalid credentials"));
        }
    } else if ($role === 'chef') {
        // chef login uses email? Wait, let's check schema. Chef has 'email' and 'phno'. Sometimes they use phno or email.
        // I'll check both
        $query = "SELECT * FROM chef WHERE (email = :username OR phno = :username) AND password = :password";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode(array("message" => "Login successful", "role" => "chef", "user" => $row));
            http_response_code(200);
        } else {
            http_response_code(401);
            echo json_encode(array("message" => "Invalid credentials"));
        }
    } else if ($role === 'user') {
        // user login uses email
        $query = "SELECT * FROM user WHERE email = :username AND password = :password";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode(array("message" => "Login successful", "role" => "user", "user" => $row));
            http_response_code(200);
        } else {
            http_response_code(401);
            echo json_encode(array("message" => "Invalid credentials"));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Invalid role"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data. Provide username, password, and role."));
}
?>
