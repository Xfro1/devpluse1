<?php
// 1. بدء الجلسة
session_start();

// 2. تحديد المسارات واستدعاء ملف الربط (لازم أول شي!)
$absolute_path = realpath(dirname(__FILE__)) . DIRECTORY_SEPARATOR . 'db.php';
$includes_path = realpath(dirname(__FILE__)) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'db.php';

if (file_exists($absolute_path)) {
    require_once $absolute_path;
} elseif (file_exists($includes_path)) {
    require_once $includes_path;
} else {
    die("❌ خطأ: ملف db.php غير موجود نهائياً!");
}

// 3. فحص هل المتغير $conn جاهز للاستخدام؟
if (!isset($conn)) {
    die("❌ خطأ: المتغير conn غير موجود داخل ملف db.php");
}

// 4. إذا مسجل دخول، يروح للداشبورد
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// 5. معالجة بيانات الـ POST (هنا نستخدم mysqli_real_escape_string)
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        if ($password === $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "كلمة المرور غلط!";
        }
    } else {
        $error = "الإيميل غير مسجل!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevPulse | Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            background: #080808; 
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: #121212; 
            padding: 40px; 
            border-radius: 20px;
            border: 1px solid #222; 
            width: 380px; 
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }
        .login-card i.logo-icon { 
            font-size: 45px; 
            color: var(--accent, #00ff88); 
            margin-bottom: 20px; 
        }
        h2 { color: white; margin-bottom: 10px; }
        p { color: #666; font-size: 14px; margin-bottom: 25px; }
        
        .error-msg {
            background: rgba(255, 68, 68, 0.1);
            color: #ff4444;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 13px;
            border: 1px solid rgba(255, 68, 68, 0.2);
        }

        .form-group { margin-bottom: 15px; text-align: left; }
        
        input {
            width: 100%; 
            padding: 14px; 
            background: #1a1a1a; 
            border: 1px solid #333;
            color: white; 
            border-radius: 10px; 
            outline: none;
            box-sizing: border-box;
            transition: 0.3s;
        }
        input:focus { 
            border-color: var(--accent, #00ff88); 
            background: #222;
        }
        
        .login-btn {
            width: 100%; 
            padding: 14px; 
            background: var(--accent, #00ff88);
            border: none; 
            border-radius: 10px; 
            cursor: pointer;
            font-weight: bold; 
            font-size: 16px;
            margin-top: 15px;
            transition: 0.3s;
            color: #000;
        }
        .login-btn:hover {
            filter: brightness(1.2);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <i class="fas fa-bolt logo-icon"></i>
        <h2>Welcome to DevPulse</h2>
        <p>Login to your database account</p>
        
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="login-btn">Start Session</button>
        </form>
    </div>

</body>
</html>