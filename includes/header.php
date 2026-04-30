<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevPulse | Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="brand">
                <i class="fas fa-bolt"></i>
                <span class="brand-text">DEVPULSE</span>
            </div>
            <button class="toggle-btn-inner" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <nav class="nav-links">
            <a href="dashboard.php"><i class="fas fa-columns"></i> <span class="nav-text">Dashboard</span></a>
            <a href="tool.php"><i class="fas fa-tools"></i> <span class="nav-text">Tool Hub</span></a>
            <a href="tasks.php"><i class="fas fa-tasks"></i> <span class="nav-text">Tasks</span></a>
            <a href="profile.php"><i class="fas fa-user-shield"></i> <span class="nav-text">Profile</span></a>
        </nav>
    </aside>
    <div class="main-content" id="mainContent">