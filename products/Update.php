<?php


require_once "../inc/config.php";

requestMethod("post");


$uri = explode('/', $_SERVER['REQUEST_URI']);

$id = end($uri);

if(!$id || !is_numeric($id)){
    apiResponse(400, "missing required parameters");
}
else{
    $query = "SELECT * FROM products WHERE id = $id";

    $result = mysqli_query($conn, $query);

    $product = mysqli_fetch_assoc($result);

    if(empty($product)){
        apiResponse(404, "product not found", $product);
    }
}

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
    $query = "UPDATE products SET 
        name = '$name',
        code = '$code',
        description = '$description',
        price = '$price',
        supplier_id = $supplier_id,
        image = '$imageName'
        WHERE id = $id;
        ";

    $result = mysqli_query($conn, $query);

    if($result){
        
        $query = "SELECT * FROM products WHERE id = $id";

        $result = mysqli_query($conn, $query);

        $product = mysqli_fetch_assoc($result);

        // move_uploaded_file($image['tmp_name'], "../uploads/products/$imageName");

        apiResponse(201, "product updated successfully", $product);
    }
    else{
        apiResponse(500, "product failed created successfully");

    }
}



?>