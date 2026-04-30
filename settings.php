<?php
session_start();
include 'includes/db.php'; 
// التأكد من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";

// 1. منطق تحديث البيانات (اسم المستخدم وصورة البروفايل)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $new_name = mysqli_real_escape_string($conn, $_POST['new_name']);
    $new_img = mysqli_real_escape_string($conn, $_POST['new_img_url']);

    // تحديث في قاعدة البيانات
    $update_sql = "UPDATE users SET username = '$new_name', avatar = '$new_img' WHERE id = '$user_id'";
    
    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['user_name'] = $new_name;
        $_SESSION['user_image'] = $new_img;
        $success = "Profile updated successfully!";
    }
}

// 2. منطق مسح جميع المهام 
if (isset($_GET['clear']) && $_GET['clear'] == 'true') {
    $clear_sql = "DELETE FROM tasks WHERE user_id = '$user_id'";
    mysqli_query($conn, $clear_sql);
    header("Location: settings.php?cleared=success");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DevPulse | Settings</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
    <main class="main-content" id="mainContent">
        <div class="content-box" style="max-width: 600px; margin: 50px auto; background: #121212; padding: 30px; border-radius: 20px; border: 1px solid #222;">
            <h2><i class="fas fa-cog"></i> Account Settings</h2>
            <p style="opacity: 0.6; margin-bottom: 30px;">Update your personal information</p>

            <?php if($success) echo "<p style='color: var(--accent, #00ff88); background: rgba(0,255,136,0.1); padding: 10px; border-radius: 8px;'>$success</p>"; ?>
            <?php if(isset($_GET['cleared'])) echo "<p style='color: #ff4444; background: rgba(255,68,68,0.1); padding: 10px; border-radius: 8px;'>All tasks have been cleared!</p>"; ?>

            <form method="POST" style="display: flex; flex-direction: column; gap: 20px;">
                <div class="input-group" style="text-align: left;">
                    <label style="color: #888; display: block; margin-bottom: 8px;">Display Name</label>
                    <input type="text" name="new_name" value="<?php echo $_SESSION['user_name']; ?>" 
                           style="width: 100%; padding: 12px; background: #1a1a1a; border: 1px solid #333; color: white; border-radius: 8px; box-sizing: border-box;">
                </div>

                <div class="input-group" style="text-align: left;">
                    <label style="color: #888; display: block; margin-bottom: 8px;">Profile Image URL</label>
                    <input type="text" name="new_img_url" value="<?php echo $_SESSION['user_image']; ?>" placeholder="Paste image link here..."
                           style="width: 100%; padding: 12px; background: #1a1a1a; border: 1px solid #333; color: white; border-radius: 8px; box-sizing: border-box;">
                </div>

                <button type="submit" name="update_profile" class="add-btn" 
                        style="width: fit-content; background: var(--accent, #00ff88); color: #000; padding: 12px 25px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">
                    Save Changes
                </button>
            </form>

            <hr style="border: 0; border-top: 1px solid #333; margin: 40px 0;">
            
            <div style="text-align: left;">
                <h3 style="color: #ff4444;">Danger Zone</h3>
                <p style="opacity: 0.6; font-size: 14px;">Once you delete your tasks, they cannot be recovered from the database.</p>
                <button onclick="clearTasks()" style="margin-top: 10px; background: rgba(255, 68, 68, 0.1); color: #ff4444; border: 1px solid #ff4444; padding: 10px 20px; border-radius: 8px; cursor: pointer; transition: 0.3s;">
                    Clear All Tasks
                </button>
            </div>
        </div>
    </main>

    <script>
        function clearTasks() {
            if(confirm('Warning: This will delete ALL your tasks from the database. Proceed?')) {
                window.location.href = 'settings.php?clear=true';
            }
        }
    </script>
</body>
</html>