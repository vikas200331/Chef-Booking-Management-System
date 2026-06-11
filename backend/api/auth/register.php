<?php
require_once '../../config/cors.php';
require_once '../../config/Database.php';

header("Content-Type: application/json; charset=UTF-8");

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->role)) {
    if ($data->role === 'chef') {
        // Required fields for chef
        if (!empty($data->cateringname) && !empty($data->name) && !empty($data->phno) && !empty($data->password)) {
            $query = "INSERT INTO chef SET status='Requested', cateringname=:cateringname, name=:name, phno=:phno, experience=:experience, email=:email, location=:location, expert_in=:expert_in, dishtype=:dishtype, password=:password, nomembers=:nomembers";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':cateringname', $data->cateringname);
            $stmt->bindParam(':name', $data->name);
            $stmt->bindParam(':phno', $data->phno);
            $stmt->bindParam(':experience', $data->experience);
            $stmt->bindParam(':email', $data->email);
            $stmt->bindParam(':location', $data->location);
            $stmt->bindParam(':expert_in', $data->expert_in);
            $stmt->bindParam(':dishtype', $data->dishtype);
            $stmt->bindParam(':password', $data->password);
            $stmt->bindParam(':nomembers', $data->nomembers);
            
            if($stmt->execute()) {
                http_response_code(201);
                echo json_encode(array("message" => "Chef registered successfully. Awaiting approval."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to register chef."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Incomplete data for chef registration."));
        }
    } else if ($data->role === 'user') {
        if (!empty($data->name) && !empty($data->email) && !empty($data->password)) {
            $query = "INSERT INTO user SET name=:name, phnumber=:phnumber, email=:email, address=:address, dob=:dob, password=:password";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $data->name);
            $stmt->bindParam(':phnumber', $data->phnumber);
            $stmt->bindParam(':email', $data->email);
            $stmt->bindParam(':address', $data->address);
            $stmt->bindParam(':dob', $data->dob);
            $stmt->bindParam(':password', $data->password);
            
            if($stmt->execute()) {
                http_response_code(201);
                echo json_encode(array("message" => "User registered successfully."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to register user."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Incomplete data for user registration."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Invalid role."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Role is required."));
}
?>
