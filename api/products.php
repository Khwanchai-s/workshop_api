<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

include_once "../config/database.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    // ======================
    // GET (อ่านข้อมูลทั้งหมด)
    // ======================
    case 'GET':

        $sql = "SELECT * FROM products";
        $result = $conn->query($sql);

        $products = [];

        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }

        echo json_encode($products, JSON_UNESCAPED_UNICODE);
        break;

    // ======================
    // POST (เพิ่มข้อมูล)
    // ======================
    case 'POST':

         $data = json_decode(file_get_contents("php://input"));

        $name = $conn->real_escape_string($data->product_name);
        $price = $conn->real_escape_string($data->price);

        $sql = "INSERT INTO products (product_name, price) VALUES ('{$name}', '{$price}')";

        if ($conn->query($sql)) {
            echo json_encode([
                "status" => 201,
                "message" => "Product created successfully"
            ], JSON_UNESCAPED_UNICODE);
        }

        break;


    // ======================
    // PUT (แก้ไขข้อมูล)
    // ======================
    case 'PUT':

        $data = json_decode(file_get_contents("php://input"));

        $name = $conn->real_escape_string($data->product_name);
        $price = $conn->real_escape_string($data->price);
        $id = (int) $data->id;

        $sql = "UPDATE products SET product_name='{$name}', price='{$price}' WHERE id={$id}";

        if ($conn->query($sql)) {
            echo json_encode([
                "status" => 200,
                "message" => "Product updated successfully"
            ], JSON_UNESCAPED_UNICODE);
        }

        break;

    // ======================
    // DELETE (ลบข้อมูล)
    // ======================
    case 'DELETE':

        $data = json_decode(file_get_contents("php://input"));

        $id = (int) $data->id;

        $sql = "DELETE FROM products WHERE id={$id}";

        if ($conn->query($sql)) {
            echo json_encode([
                "status" => 200,
                "message" => "Product deleted successfully"
            ], JSON_UNESCAPED_UNICODE);
        }

        break;

    default:
        echo json_encode([
            "status" => 400,
            "message" => "Invalid request"
        ], JSON_UNESCAPED_UNICODE);
}
?>
