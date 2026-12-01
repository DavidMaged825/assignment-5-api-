<?php


require_once "../inc/config.php";

requestMethod("post");


$uri = explode('/', $_SERVER['REQUEST_URI']);

$id = end($uri);

if(!$id || !is_numeric($id)){
    apiResponse(400, "missing required parameters");
}
else{
    $query = "SELECT * FROM supplier WHERE id = $id";

    $result = mysqli_query($conn, $query);

    $supplier = mysqli_fetch_assoc($result);

    if(empty($supplier)){
        apiResponse(404, "supplier not found", $supplier);
    }
}

$data = json_decode(file_get_contents("php://input"), true);

if(!$data){
    $data = $_POST;
}

$name = $data['name'] ?? '';
$phone = $data['phone'] ?? '';
$email = $data['email'] ?? '';
$birth_date = $data['birth_date'] ?? null;


$birth_date_sql = empty($birth_date) ? "NULL" : "'$birth_date'";

if(empty($name)){
    apiResponse(422, "supplier name is required");
}

if(empty($phone)){
    apiResponse(422, "supplier phone is required");
}

if(empty($email)){
    apiResponse(422, "supplier email is required");
}


$query = "UPDATE supplier SET 
    name = '$name',
    phone = '$phone',
    email = '$email',
    birth_date = $birth_date_sql
    WHERE id = $id;
    ";

$result = mysqli_query($conn, $query);

if($result){
    
    $query = "SELECT * FROM supplier WHERE id = $id";

    $result = mysqli_query($conn, $query);

    $supplier = mysqli_fetch_assoc($result);

    apiResponse(201, "supplier updated successfully", $supplier);
}
else{
    apiResponse(500, "supplier failed created successfully");

}

?>