<?php
// عرض الأخطاء للتصحيح
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// بدء الجلسة
session_start();

// التحقق من أن المستخدم مسجل دخول
if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // غير مصرح
    echo json_encode(["error" => "لم يتم تسجيل الدخول"]);
    exit();
}

$user_id = $_SESSION['user_id'];

// الاتصال بقاعدة البيانات
$host = 'localhost';
$db = 'dalily';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// استقبال بيانات JSON
$data = json_decode(file_get_contents("php://input"), true);

// التحقق من وجود البيانات المطلوبة
if (isset($data["hotel_name"], $data["hotel_image"], $data["hotel_price"], $data["details_link"])) {
   $name = $conn->real_escape_string($data["hotel_name"]);
$image = urldecode($conn->real_escape_string($data["hotel_image"]));
$price = intval($data["hotel_price"]);
$link = urldecode($conn->real_escape_string($data["details_link"]));

    // التحقق من عدم تكرار نفس الفندق لنفس المستخدم
    $check = $conn->query("SELECT * FROM favourites WHERE hotel_name = '$name' AND user_id = $user_id");
    if ($check->num_rows === 0) {
        $sql = "INSERT INTO favourites (hotel_name, hotel_image, hotel_price, details_link, user_id) 
                VALUES ('$name', '$image', $price, '$link', $user_id)";
        if ($conn->query($sql) === TRUE) {
            echo json_encode(["success" => "تمت الإضافة بنجاح"]);
        } else {
            echo json_encode(["error" => "فشل في الإضافة"]);
        }
    } else {
        echo json_encode(["message" => "الفندق موجود بالفعل في المفضلة"]);
    }
} else {
    echo json_encode(["error" => "بيانات غير مكتملة"]);
}

$conn->close();
?>