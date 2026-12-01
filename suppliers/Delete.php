<?php


require_once "../inc/config.php";

requestMethod("delete");

$uri = explode('/', $_SERVER['REQUEST_URI']);

$id = end($uri);

if(!$id || !is_numeric($id)){
    apiResponse(400, "missing required parameters");
}
else{
    $query = "SELECT * FROM supplier WHERE id = $id";

    $result = mysqli_query($conn, $query);

    $product = mysqli_fetch_assoc($result);

    if(empty($product)){
        apiResponse(404, "supplier not found");
    }


    $query = "DELETE FROM supplier WHERE id = $id";

    $result = mysqli_query($conn, $query);

    if($result){
        apiResponse(200, "supplier deleted successfully");
    }
}




?>