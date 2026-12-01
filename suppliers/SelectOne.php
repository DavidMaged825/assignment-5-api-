<?php


require_once "../inc/config.php";

requestMethod("get");

$uri = explode('/', $_SERVER['REQUEST_URI']);

$id = end($uri);

if(!$id || !is_numeric($id)){
    apiResponse(400, "missing required parameters");
}
else{
    $query = "SELECT * FROM supplier WHERE id = $id";

    $result = mysqli_query($conn, $query);

    $supplier = mysqli_fetch_assoc($result);

    if(!empty($supplier)){
        apiResponse(200, "supplier retrieved successfully", $supplier);
    }else{
        apiResponse(404, "supplier not found");

    }
}


?>