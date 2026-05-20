<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $host = 'localhost';
  $db = 'dalily';  
  $user = 'root';
  $pass = '';
  $conn = new mysqli($host, $user, $pass, $db);

  if ($conn->connect_error) {
      die("فشل الاتصال: " . $conn->connect_error);
  }

  $conn->set_charset("utf8");

  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $phone = $_POST['phone'];  

  if (!empty($name) && !empty($password) && !empty($email) && !empty($phone) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

    // تحقق من وجود الإيميل مسبقًا
    $checkQuery = $conn->prepare("SELECT id FROM new_account WHERE email = ?");
    $checkQuery->bind_param("s", $email);
    $checkQuery->execute();
    $checkQuery->store_result();

    if ($checkQuery->num_rows > 0) {
      $successMessage = "❌ البريد الإلكتروني مسجل مسبقاً.";
    } else {
      // تشفير كلمة السر
      $hashedPassword = $password;

      // حفظ بيانات new_account
      $stmt = $conn->prepare("INSERT INTO new_account (name, email, password) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $name, $email, $hashedPassword);

      if ($stmt->execute()) {
          $new_user_id = $conn->insert_id;
          $_SESSION['user_id'] = $new_user_id;

          // حفظ رقم الهاتف مع بقية البيانات في personal_info
          $stmt2 = $conn->prepare("INSERT INTO personal_info (user_id, name, phone, email) VALUES (?, ?, ?, ?)");
          $stmt2->bind_param("isss", $new_user_id, $name, $phone, $email);
          $stmt2->execute();
          $stmt2->close();

          header("Location: الصفحه الرئيسيه.php");
          exit();
      } else {
        $successMessage = "❌ حدث خطأ أثناء الحفظ: " . $stmt->error;
      }

      $stmt->close();
    }

    $checkQuery->close();
  } else {
    $successMessage = "❌ يرجى إدخال جميع الحقول بشكل صحيح.";
  }

  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إنشاء حساب جديد</title>
  <link rel="stylesheet" href="../css/styles3.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
</head>
<body>

<div class="top-green-bar"></div>
<div class="container">
  <div class="back-arrow-inside">
    <a href="عربي.php">
      <img src="../foto/arrow.png" alt="رجوع">
    </a>
  </div>

  <div class="form">
    <h2>إنشاء حساب جديد</h2>

    <form method="POST" action="">
      <label for="name">الإسم</label>
      <input type="text" id="name" name="name" placeholder="أدخل اسمك" required>

      <label for="email">البريد الإلكتروني</label>
      <input type="email" id="email" name="email" placeholder="أدخل البريد الإلكتروني" required>
      
      <label for="password">كلمة السر</label>
      <input type="password" id="password" name="password" placeholder="أدخل كلمة السر" required>

      <label for="phone">رقم الهاتف</label>
      <input type="text" id="phone" name="phone" placeholder="أدخل رقم الهاتف" required>

      <button type="submit">إنشاء حساب</button>
    </form>

    <?php if (!empty($successMessage)): ?>
      <div class="success-message">
        <?php echo $successMessage; ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="logo">
    <img src="../foto/لوقو.jpg" alt="شعار دليلي">
  </div>
</div>
</body>
</html>