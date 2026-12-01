<?php


require_once "../inc/config.php";

requestMethod("post");


$data = json_decode(file_get_contents("php://input"), true);

if(!$data){
    $data = $_POST;
}

$name = $data['name'] ?? '';
$code = $data['code'] ?? '';
$description = $data['description'] ?? null;
$price = $data['price'] ?? '';
$supplier_id = $data['supplier_id'] ?? '';
$image = $_FILES['image'] ?? null;
$imageName = $image['name'] ?? null;


if(empty($name)){
    apiResponse(422, "product name is required");
}

if(empty($code)){
    apiResponse(422, "product code is required");
}

if(empty($price)){
    apiResponse(422, "product price is required");
}

if(empty($supplier_id)){
    apiResponse(422, "product supplier_id is required");
}

$is_exsit_supplier_id = "SELECT * FROM supplier WHERE id = $supplier_id";

$result = mysqli_query($conn, $is_exsit_supplier_id);

$supplier = mysqli_fetch_assoc($result);

if(!$supplier){
    apiResponse(404, "supplier id not found");
}
else{
    $query = "INSERT INTO products (name, code, description, price, supplier_id, image)
        VALUES ('$name', '$code', '$description', '$price', $supplier_id, '$imageName')";

    $query_inserted = mysqli_query($conn, $query);

    if($query_inserted ){
        $id = mysqli_insert_id($conn);
        
        $query = "SELECT * FROM products WHERE id = $id";

        $result = mysqli_query($conn, $query);

        $product = mysqli_fetch_assoc($result);

        // move_uploaded_file($image['tmp_name'], "../uploads/products/$imageName");

        apiResponse(201, "product created successfully", $product);
    }
    else{
        apiResponse(500, "product failed created successfully");

    }
}


?>