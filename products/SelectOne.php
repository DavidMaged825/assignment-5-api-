<?php


require_once "../inc/config.php";

requestMethod("get");

$uri = explode('/', $_SERVER['REQUEST_URI']);

$id = end($uri);

if(!$id || !is_numeric($id)){
    apiResponse(400, "missing required parameters");
}
else{
    $query = "SELECT * FROM products WHERE id = $id";

    $result = mysqli_query($conn, $query);

    $product = mysqli_fetch_assoc($result);

    if(!empty($product)){
        apiResponse(200, "product retrieved successfully", $product);
    }else{
        apiResponse(404, "product not found");

    }
}


?>