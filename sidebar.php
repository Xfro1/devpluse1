<?php
// تحديد اسم الصفحة الحالية لتمييز الرابط النشط تلقائياً
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
/* المتغيرات الأساسية المتوافقة مع ستايل المشروع */
:root {
    --bg-sidebar: #121212;
    --accent: #00E676; 
    --text-sec: #B0B0B0;
    --border: #2A2A2A;
    --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.sidebar {
    width: 240px;
    height: 100vh;
    background-color: var(--bg-sidebar);
    border-right: 1px solid var(--border);
    padding: 20px 15px;
    display: flex;
    flex-direction: column;
    position: fixed;
    left: 0;
    top: 0;
    transition: var(--transition);
    z-index: 1000;
    overflow: hidden;
}

.sidebar.closed { 
    width: 70px; 
}

.sidebar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 5px;
    margin-bottom: 25px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 16px;
    font-weight: 800;
    color: var(--accent);
    white-space: nowrap;
}

.sidebar.closed .brand-text, 
.sidebar.closed .nav-text { 
    display: none; 
}

.toggle-btn-inner {
    background: #212020;
    border: 1px solid #333;
    color: var(--accent);
    width: 32px;
    height: 32px;
    border-radius: 6px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.3s;
}

.toggle-btn-inner:hover {
    background: var(--accent);
    color: #000;
}

.nav-links {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.nav-links a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--text-sec);
    text-decoration: none;
    padding: 12px 15px;
    border-radius: 10px;
    font-size: 14px;
    transition: 0.3s;
    white-space: nowrap;
}

.nav-links a:hover {
    background: rgba(255, 255, 255, 0.05);
    color: var(--accent);
}

/* الرابط النشط - يتم تفعيله برمجياً */
.nav-links a.active {
    background: linear-gradient(90deg, rgba(0, 255, 136, 0.1) 0%, rgba(0, 255, 136, 0.02) 100%);
    color: var(--accent);
    border-left: 3px solid var(--accent);
}

/* التحكم في إزاحة المحتوى الرئيسي */
body:not(.sidebar-closed) .main-content {
    margin-left: 240px;
}

body.sidebar-closed .main-content {
    margin-left: 70px;
}
</style>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand"><i class="fas fa-bolt"></i> <span class="brand-text">DEVPULSE</span></div>
        <button class="toggle-btn-inner" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    </div>
    <nav class="nav-links">
        <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <i class="fas fa-columns"></i> <span class="nav-text">Dashboard</span>
        </a>
        <a href="tool.php" class="<?php echo ($current_page == 'tool.php') ? 'active' : ''; ?>">
            <i class="fas fa-tools"></i> <span class="nav-text">Tool Hub</span>
        </a>
        <a href="tasks.php" class="<?php echo ($current_page == 'tasks.php') ? 'active' : ''; ?>">
            <i class="fas fa-tasks"></i> <span class="nav-text">Tasks</span>
        </a>
        <a href="profile.php" class="<?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
            <i class="fas fa-user-shield"></i> <span class="nav-text">Profile</span>
        </a>
    </nav>
</aside>

<script>
// دالة التبديل مع حفظ الحالة في المتصفح لعدم ضياعها عند تحديث الصفحة
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const body = document.body;
    
    sidebar.classList.toggle('closed');
    body.classList.toggle('sidebar-closed');
    
    // حفظ الحالة
    if (sidebar.classList.contains('closed')) {
        localStorage.setItem('sidebarStatus', 'closed');
    } else {
        localStorage.setItem('sidebarStatus', 'open');
    }
}

// تنفيذ الحالة المحفوظة فور تحميل الصفحة
(function() {
    const savedStatus = localStorage.getItem('sidebarStatus');
    if (savedStatus === 'closed') {
        const sidebar = document.getElementById('sidebar');
        if(sidebar) sidebar.classList.add('closed');
        document.body.classList.add('sidebar-closed');
    }
})();
</script>