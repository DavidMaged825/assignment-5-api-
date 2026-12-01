<?php


require_once "../inc/config.php";

requestMethod("delete");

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
        apiResponse(404, "product not found");
    }


    $query = "DELETE FROM products WHERE id = $id";

    $result = mysqli_query($conn, $query);

    if($result){
        apiResponse(200, "product deleted successfully");
    }
}




?>