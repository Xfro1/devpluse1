<?php
session_start();

// بيانات ثابتة لضمان استقرار العرض في حال عدم وجود قاعدة بيانات
$userName  = "Farah Hadi";
$userEmail = "dev.farah@example.com";
$userRole  = "Full Stack Developer";
$userImg   = "https://ui-avatars.com/api/?name=Farah+Hadi&background=0D0D0D&color=00ff88";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevPulse | Professional Profile</title>
    <link rel="stylesheet" href="css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ستايلات إضافية لضمان تطابق الشكل مع طلبك */
        body { background-color: #0D0D0D; color: white; margin: 0; display: flex; font-family: 'Segoe UI', sans-serif; }
        .main-content { flex: 1; margin-left: 240px; padding: 40px; }
        .profile-container { max-width: 1100px; margin: 0 auto; }
        
        .profile-header { 
            background: #161616; padding: 40px; border-radius: 20px; 
            display: flex; align-items: center; gap: 30px; border: 1px solid #2A2A2A;
            margin-bottom: 30px;
        }

        .avatar-wrapper { position: relative; }
        .profile-avatar { width: 120px; height: 120px; border-radius: 50%; border: 2px solid #00ff88; padding: 5px; }
        .status-dot { width: 18px; height: 18px; background: #00ff88; border: 3px solid #161616; border-radius: 50%; position: absolute; bottom: 10px; right: 10px; }

        .badge { background: rgba(0, 255, 136, 0.1); color: #00ff88; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        
        .profile-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; }
        .info-card { background: #161616; padding: 25px; border-radius: 15px; border: 1px solid #2A2A2A; }
        
        .info-card h3 { color: #00ff88; margin-top: 0; font-size: 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        
        .detail-row { display: flex; justify-content: space-between; margin-bottom: 15px; border-bottom: 1px solid #222; padding-bottom: 10px; }
        .detail-row label { color: #888; }
        
        /* Technical Skills */
        .skill-item { margin-bottom: 20px; }
        .skill-info { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; }
        .skill-bar { width: 100%; height: 8px; background: #222; border-radius: 10px; overflow: hidden; }
        .skill-progress { height: 100%; background: #00ff88; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 255, 136, 0.3); }

        /* Sidebar Styling */
        .sidebar { width: 240px; height: 100vh; background: #111; position: fixed; left: 0; top: 0; border-right: 1px solid #2A2A2A; padding: 20px; }
        .brand { color: #00ff88; font-size: 22px; font-weight: bold; margin-bottom: 40px; }
        .nav-links a { display: flex; align-items: center; gap: 15px; color: #888; text-decoration: none; padding: 12px; border-radius: 10px; transition: 0.3s; }
        .nav-links a.active { background: rgba(0, 255, 136, 0.1); color: #00ff88; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="brand"><i class="fas fa-bolt"></i> DEVPULSE</div>
        <nav class="nav-links">
            <a href="dashboard.php"><i class="fas fa-columns"></i> Dashboard</a>
            <a href="tool.php"><i class="fas fa-tools"></i> Tool Hub</a>
            <a href="tasks.php"><i class="fas fa-tasks"></i> Tasks</a>
            <a href="profile.php" class="active"><i class="fas fa-user-shield"></i> Profile</a>
        </nav>
    </aside>

    <div class="main-content">
        <div class="profile-container">
            <div class="profile-header">
                <div class="avatar-wrapper">
                    <img src="<?php echo $userImg; ?>" class="profile-avatar">
                    <div class="status-dot"></div>
                </div>
                <div class="profile-info">
                    <span class="badge">PRO ACCOUNT</span>
                    <h1 style="margin: 10px 0; font-size: 32px;"><?php echo $userName; ?></h1>
                    <p style="color: #888; margin: 0;"><?php echo $userRole; ?></p>
                </div>
            </div>

            <div class="profile-grid">
                <div class="info-card">
                    <h3><i class="fas fa-user-circle"></i> Personal Information</h3>
                    <div class="detail-row"><label>Email</label><span><?php echo $userEmail; ?></span></div>
                    <div class="detail-row"><label>Location</label><span>Iraq, Baghdad</span></div>
                    <div class="detail-row"><label>Experience</label><span>2+ Years</span></div>

                    <h3 style="margin-top: 30px;"><i class="fas fa-code"></i> Technical Skills</h3>
                    
                    <div class="skill-item">
                        <div class="skill-info"><span>Backend (PHP / Laravel)</span><span>90%</span></div>
                        <div class="skill-bar"><div class="skill-progress" style="width: 90%;"></div></div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-info"><span>Frontend (React / CSS)</span><span>85%</span></div>
                        <div class="skill-bar"><div class="skill-progress" style="width: 85%;"></div></div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-info"><span>AI Tools Integration</span><span>95%</span></div>
                        <div class="skill-bar"><div class="skill-progress" style="width: 95%;"></div></div>
                    </div>
                </div>

                <div class="info-card">
                    <h3><i class="fas fa-shield-alt"></i> Security & System</h3>
                    <div class="detail-row"><label>Account Status</label><span style="color:#00ff88;">Verified Pro</span></div>
                    <div class="detail-row"><label>2FA Auth</label><span style="color: #ffcc00;">Enabled</span></div>
                    
                    <h3 style="margin-top: 30px; font-size: 14px;">Quick Actions</h3>
                    <div style="display: grid; gap: 10px;">
                        <button style="cursor:pointer; text-align:left; width:100%; background:#1a1a1a; border:1px solid #333; color:white; padding:12px; border-radius:8px;">
                            <i class="fas fa-key" style="color:#00ff88;"></i> Change Password
                        </button>
                        <button style="cursor:pointer; text-align:left; width:100%; background:#1a1a1a; border:1px solid #333; color:white; padding:12px; border-radius:8px;">
                            <i class="fas fa-history" style="color:#00ff88;"></i> Activity Logs
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>