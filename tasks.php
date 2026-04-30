<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 1. الاتصال بقاعدة البيانات
$host = "localhost"; $user = "root"; $pass = ""; $dbname = "devpuls_db"; 
$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) { die("Database Connection Failed"); }

// التأكد من تسجيل الدخول
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// 2. جلب المهام
$tasks_query = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id = '$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DevPulse | Smart Tasks</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --accent: #00ff88; }
        body { background: #131212; color: white; font-family: 'Inter', sans-serif; margin: 0; }
        .task-grid-container { display: grid; grid-template-columns: 1fr 350px; gap: 20px; padding: 20px; }
        
        /* Timer Design */
        .timer-section { background: #121212; padding: 30px; border-radius: 20px; border: 1px solid #222; text-align: center; height: fit-content; position: sticky; top: 20px; }
        .timer-display { font-size: 4rem; font-family: 'Courier New', monospace; color: var(--accent); margin-bottom: 10px; }
        .focus-mode-active { border: 2px solid var(--accent); box-shadow: 0 0 20px rgba(0, 255, 136, 0.2); }
        
        /* Task Cards */
        .task-card { background: #121212; border-left: 4px solid #444; padding: 18px; margin-bottom: 12px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #222; }
        .priority-urgent { border-left-color: #ff4444; }
        .priority-medium { border-left-color: #ffcc00; }
        .priority-low { border-left-color: #00ff88; }
        
        .add-btn { background: var(--accent); color: black; border: none; padding: 10px 25px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .add-btn:hover { opacity: 0.8; transform: scale(1.05); }
        
        .btn-focus { background: rgba(0, 255, 136, 0.1); color: var(--accent); border: 1px solid var(--accent); padding: 8px 15px; border-radius: 8px; cursor: pointer; }
        .timer-btn { background: #1a1a1a; border: 1px solid #333; color: white; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; }
    </style>
</head>
<body>


    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="brand"><i class="fas fa-bolt"></i> <span class="brand-text">DEVPULSE</span></div>
            <button class="toggle-btn-inner" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        </div>
        <nav class="nav-links">
            <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? : ''; ?>">
                <i class="fas fa-columns"></i> <span class="nav-text">Dashboard</span>
            </a>
            <a href="tool.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'tool.php' ?  : ''; ?>">
                <i class="fas fa-tools"></i> <span class="nav-text">Tool Hub</span>
            </a>
            <a href="tasks.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'tasks.php' ?  : ''; ?>">
                <i class="fas fa-tasks"></i> <span class="nav-text">Tasks</span>
            </a>
            <a href="profile.php" class=""> <i class="fas fa-user-shield"></i> <span class="nav-text">Profile</span>
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <header style="padding: 20px;">
            <h1>Productivity Hub</h1>
            <p>Welcome back, <b><?php echo htmlspecialchars($user_name); ?></b></p>
        </header>

        <div class="task-grid-container">
            <div class="tasks-section">
                <!-- Add Task Bar -->
                <div class="add-task-bar" style="background:#121212; padding:20px; border-radius:15px; display:flex; gap:10px; margin-bottom:20px; border: 1px solid #222;">
                    <input type="text" id="taskInput" placeholder="What needs to be done?" style="flex:1; background:#0b0f19; border:1px solid #333; color:white; padding:12px; border-radius:8px;">
                    <select id="priorityInput" style="background:#0b0f19; color:white; border:1px solid #333; padding:10px; border-radius:8px;">
                        <option value="Low">Low</option>
                        <option value="Medium">Medium</option>
                        <option value="Urgent">Urgent</option>
                    </select>
                    <button onclick="addTask()" class="add-btn">Add Task</button>
                </div>

                <div id="tasksContainer">
                    <?php while($row = mysqli_fetch_assoc($tasks_query)): ?>
                        <div class="task-card priority-<?php echo strtolower($row['priority']); ?>">
                            <div>
                                <h4 style="margin:0;"><?php echo htmlspecialchars($row['task_name'] ?? $row['name'] ?? 'Untitled Task'); ?></h4>
                                <small style="color:#555;"><?php echo strtoupper($row['priority']); ?> PRIORITY</small>
                            </div>
                            <div>
                                <button class="btn-focus" onclick="focusOnTask('<?php echo htmlspecialchars($row['task_name'] ?? $row['name'] ?? 'Task'); ?>', '<?php echo strtolower($row['priority']); ?>')">
                                    <i class="fas fa-bullseye"></i> Focus
                                </button>
                                <button onclick="deleteTask(<?php echo $row['id']; ?>)" style="background:none; border:none; color:#ff4444; cursor:pointer; margin-left:10px;"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Timer Section -->
            <div class="timer-section" id="timerCard">
                <span id="currentTaskLabel"></span>
                <div class="timer-display" id="timer">25:00</div>
                        
                <div style="display:flex; justify-content:center; gap:15px;">
                    <button class="timer-btn" onclick="toggleTimer()"><i id="playIcon" class="fas fa-play"></i></button>
                    <button class="timer-btn" onclick="resetTimer()"><i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </main>

    <script>
        let timer;
        let timeLeft = 25 * 60;
        let isRunning = false;

        function updateTimerDisplay() {
            const mins = Math.floor(timeLeft / 60);
            const secs = timeLeft % 60;
            document.getElementById('timer').innerText = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
        }

        function toggleTimer() {
            if (isRunning) {
                clearInterval(timer);
                document.getElementById('playIcon').className = "fas fa-play";
            } else {
                timer = setInterval(() => {
                    if (timeLeft > 0) { timeLeft--; updateTimerDisplay(); }
                }, 1000);
                document.getElementById('playIcon').className = "fas fa-pause";
            }
            isRunning = !isRunning;
        }

        function resetTimer() {
            clearInterval(timer);
            isRunning = false;
            timeLeft = 25 * 60;
            updateTimerDisplay();
            document.getElementById('playIcon').className = "fas fa-play";
        }

        function focusOnTask(name, priority) {
            document.getElementById('currentTaskLabel').innerText = "" + name;
            document.getElementById('timerCard').classList.add('focus-mode-active');
            resetTimer();
            toggleTimer();
        }

        async function addTask() {
            const title = document.getElementById('taskInput').value;
            const priority = document.getElementById('priorityInput').value;
            if(!title) return;

            const response = await fetch('update_tasks.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ action: 'add', title: title, priority: priority })
            });
            
            if(response.ok) location.reload();
        }

        async function deleteTask(id) {
            if(confirm('Delete this task?')) {
                await fetch('update_tasks.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ action: 'delete', id: id })
                });
                location.reload();
            }
        }
    </script>
</body>
</html>