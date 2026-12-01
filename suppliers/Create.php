<?php


require_once "../inc/config.php";

requestMethod("post");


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

$query = "INSERT INTO supplier (name, phone, email, birth_date)
VALUES ('$name', '$phone', '$email', $birth_date_sql)";


$query_inserted = mysqli_query($conn, $query);

if($query_inserted ){
    $id = mysqli_insert_id($conn);
    
    $query = "SELECT * FROM supplier WHERE id = $id";

    $result = mysqli_query($conn, $query);

    $supplier = mysqli_fetch_assoc($result);

    apiResponse(201, "supplier created successfully", $supplier);
}
else{
    apiResponse(500, "supplier failed created successfully");

}

?>