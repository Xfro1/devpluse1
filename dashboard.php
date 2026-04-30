<?php
session_start();

// 1. الاتصال بقاعدة البيانات (تأكدي من اسم القاعدة devpuls_db)
$host = "localhost"; $user = "root"; $pass = ""; $dbname = "devpuls_db"; 
$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];

// 2. منطق المعالجة (الربط مع قاعدة البيانات)

// --- إضافة مهمة ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_task'])) {
    $taskName = mysqli_real_escape_string($conn, $_POST['task_name']);
    $priority = $_POST['priority'] ?? 'low';
    
    // إضافة للقاعدة
    mysqli_query($conn, "INSERT INTO tasks (user_id, task_name, priority, status) VALUES ('$user_id', '$taskName', '$priority', 'pending')");
    
    // تسجيل النشاط في السيشين (حتى يبقى سريع بالعرض)
    $_SESSION['activities'][] = [
        'action' => 'Created task',
        'detail' => $taskName,
        'time' => date('H:i'),
        'timestamp' => time()
    ];
    header("Location: dashboard.php");
    exit();
}

// --- إكمال / إلغاء إكمال مهمة ---
if (isset($_GET['complete_id'])) {
    $id = $_GET['complete_id'];
    // جلب الحالة الحالية لعكسها
    $res = mysqli_query($conn, "SELECT status, task_name FROM tasks WHERE id = '$id'");
    $t = mysqli_fetch_assoc($res);
    $newStatus = ($t['status'] == 'completed') ? 'pending' : 'completed';
    
    mysqli_query($conn, "UPDATE tasks SET status = '$newStatus' WHERE id = '$id'");
    
    if ($newStatus == 'completed') {
        $_SESSION['activities'][] = [
            'action' => 'Completed task',
            'detail' => $t['task_name'],
            'time' => date('H:i'),
            'timestamp' => time()
        ];
    }
    header("Location: dashboard.php");
    exit();
}

// --- حذف مهمة ---
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $res = mysqli_query($conn, "SELECT task_name FROM tasks WHERE id = '$id'");
    $t = mysqli_fetch_assoc($res);
    
    mysqli_query($conn, "DELETE FROM tasks WHERE id = '$id'");
    
    $_SESSION['activities'][] = [
        'action' => 'Deleted task',
        'detail' => $t['task_name'],
        'time' => date('H:i'),
        'timestamp' => time()
    ];
    header("Location: dashboard.php");
    exit();
}

// 3. جلب البيانات للعرض
$tasks_res = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id = '$user_id' ORDER BY id DESC");
$activeCountQuery = mysqli_query($conn, "SELECT COUNT(*) as active FROM tasks WHERE user_id = '$user_id' AND status != 'completed'");
$activeCount = mysqli_fetch_assoc($activeCountQuery)['active'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevPulse | Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        
        .sidebar { transition: 0.3s; width: 260px; }
        .sidebar.collapsed { width: 80px; }
        .sidebar.collapsed .brand-text, .sidebar.collapsed .nav-text { display: none; }
        .main-content { transition: 0.3s; margin-left: 260px; }
        .main-content.expanded { margin-left: 80px; }
        .task-item.done { opacity: 0.5; }
        .task-item.done span { text-decoration: line-through; color: #888; }
        .circle-btn { cursor: pointer; text-decoration: none; margin-right: 10px; font-size: 18px; }
.tag.high { background: rgba(255, 68, 68, 0.2); color: #ff4444; border: 1px solid #ff4444; }
.tag.med { background: rgba(255, 170, 0, 0.2); color: #ffaa00; border: 1px solid #ffaa00; } /* البرتقالي للميديم */
.tag.low { background: rgba(0, 255, 136, 0.2); color: #00ff88; border: 1px solid #00ff88; }
    </style>
</head>
<body>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="brand"><i class="fas fa-bolt"></i> <span class="brand-text">DEVPULSE</span></div>
            <button class="toggle-btn-inner" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        </div>
        <nav class="nav-links">
            <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ?  : ''; ?>">
                <i class="fas fa-columns"></i> <span class="nav-text">Dashboard</span>
            </a>
            <a href="tool.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'tool.php' ?  : ''; ?>">
                <i class="fas fa-tools"></i> <span class="nav-text">Tool Hub</span>
            </a>
            <a href="tasks.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'tasks.php' ? : ''; ?>">
                <i class="fas fa-tasks"></i> <span class="nav-text">Tasks</span>
            </a>
            <a href="profile.php" class=""> <i class="fas fa-user-shield"></i> <span class="nav-text">Profile</span>
            </a>
        </nav>
    </aside>

    <div class="main-content" id="mainContent">
        <header class="header">
            <div class="welcome-msg"><p>Welcome back, <strong><?php echo $_SESSION['user_name']; ?>!</strong></p></div>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info"><h3>Total Tools</h3><div class="number">25</div></div>
                <i class="fas fa-layer-group stat-icon"></i>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Active Tasks</h3>
                    <div class="number" style="color: var(--accent);"><?php echo str_pad($activeCount, 2, "0", STR_PAD_LEFT); ?></div>
                </div>
                <i class="fas fa-code-branch stat-icon"></i>
            </div>
            <div class="stat-card">
                <div class="stat-info"><h3>System Status</h3><div class="number" style="font-size: 16px; color: var(--accent);">Online</div></div>
                <i class="fas fa-server stat-icon"></i>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="content-box">
                <div class="box-header">
                    <h2><i class="fas fa-tasks"></i> Project Roadmap</h2>
                    <button class="add-btn" onclick="openModal()">+ Add Task</button>
                </div>
                <div class="task-list">
                    <?php if (mysqli_num_rows($tasks_res) == 0): ?>
                        <p style="opacity:0.5; padding:20px;">No tasks available.</p>
                    <?php else: ?>
                        <?php while ($task = mysqli_fetch_assoc($tasks_res)): 
                            $isDone = ($task['status'] == 'completed');
                        ?>
                            <div class="task-item <?php echo $isDone ? 'done' : ''; ?>">
                                <div class="task-left">
                                    <a href="?complete_id=<?php echo $task['id']; ?>" class="circle-btn">
                                        <i class="<?php echo $isDone ? 'fas fa-check-circle' : 'far fa-circle'; ?>" 
                                           style="color: <?php echo $isDone ? '#00ff88' : '#555'; ?>;"></i>
                                    </a>
                                    <span><?php echo htmlspecialchars($task['task_name']); ?></span>
                                </div>
                                <div class="task-right" style="display:flex; align-items:center; gap:15px;">
                                    <span class="tag <?php echo $task['priority']; ?>"><?php echo strtoupper($task['priority']); ?></span>
                                    <a href="?delete_id=<?php echo $task['id']; ?>" style="color:#ff4444;"><i class="fas fa-trash"></i></a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="content-box">
                <h2><i class="fas fa-history"></i> Recent Activity</h2>
                <div class="activity-feed">
                    <?php if (empty($_SESSION['activities'])): ?>
                        <p style="text-align:center; opacity:0.5; padding:20px;">No recent activity</p>
                    <?php else: ?>
                        <?php foreach (array_reverse($_SESSION['activities']) as $act): ?>
                            <div class="activity-item">
                                <p><?php echo $act['action']; ?>: <strong>"<?php echo htmlspecialchars($act['detail']); ?>"</strong></p>
                                <span>Today at <?php echo $act['time']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div id="taskModal" class="modal" style="display:none;">
        <div class="modal-content">
            <h3>Add New Task</h3>
            <form action="" method="POST">
                <input type="text" name="task_name" placeholder="What needs to be done?" required>
                <select name="priority">
                    <option value="high">High Priority</option>
                    <option value="med" selected>Medium Priority</option>
                    <option value="low">Low Priority</option>
                </select>
                <div class="modal-btns">
                    <button type="button" onclick="closeModal()" class="cancel-btn">Cancel</button>
                    <button type="submit" name="submit_task" class="save-btn">Save Task</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('collapsed');
            document.getElementById('mainContent').classList.toggle('expanded');
        }
        function openModal() { document.getElementById('taskModal').style.display = 'flex'; }
        function closeModal() { document.getElementById('taskModal').style.display = 'none'; }
        window.onclick = function(event) {
            let modal = document.getElementById('taskModal');
            if (event.target == modal) { closeModal(); }
        }
    </script>
</body>
</html>