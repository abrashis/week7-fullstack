<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$userTheme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

$pageBackgroundColor = ($userTheme === 'dark') ? '#1a1a1a' : '#f5f5f5';
$pageTextColor = ($userTheme === 'dark') ? '#ffffff' : '#333333';
$cardBackgroundColor = ($userTheme === 'dark') ? '#2d2d2d' : '#ffffff';
$navbarBackgroundColor = ($userTheme === 'dark') ? '#2d2d2d' : '#667eea';
$navbarTextColor = '#ffffff';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Grade Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: <?php echo $pageBackgroundColor; ?>;
            color: <?php echo $pageTextColor; ?>;
            transition: all 0.3s ease;
        }
        
        .navbar {
            background: <?php echo $navbarBackgroundColor; ?>;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar h1 {
            color: <?php echo $navbarTextColor; ?>;
            font-size: 24px;
        }
        
        .navbar nav {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .navbar a {
            color: <?php echo $navbarTextColor; ?>;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 5px;
            transition: background 0.3s;
            font-weight: 500;
        }
        
        .navbar a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .welcome-card {
            background: <?php echo $cardBackgroundColor; ?>;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .welcome-card h2 {
            font-size: 32px;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .welcome-card p {
            font-size: 18px;
            opacity: 0.8;
        }
        
        .info-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .info-card {
            background: <?php echo $cardBackgroundColor; ?>;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #667eea;
        }
        
        .info-card h3 {
            margin-bottom: 10px;
            color: #667eea;
            font-size: 18px;
        }
        
        .info-card p {
            opacity: 0.8;
            line-height: 1.6;
        }
        
        .theme-badge {
            display: inline-block;
            padding: 5px 12px;
            background: #667eea;
            color: white;
            border-radius: 20px;
            font-size: 14px;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Student Grade Portal</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="preference.php">Preferences</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
    
    <div class="container">
        <div class="welcome-card">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>! 👋</h2>
            <p>Student ID: <?php echo htmlspecialchars($_SESSION['student_id']); ?></p>
            <p>Current Theme: <span class="theme-badge"><?php echo ucfirst($userTheme); ?> Mode</span></p>
        </div>
        
        <div class="info-section">
            <div class="info-card">
                <h3>📚 Your Grades</h3>
                <p>View and track your academic performance across all subjects and semesters.</p>
            </div>
            
            <div class="info-card">
                <h3>⚙️ Preferences</h3>
                <p>Customize your experience by changing the theme between light and dark mode.</p>
            </div>
            
            <div class="info-card">
                <h3>🔒 Secure Session</h3>
                <p>Your session is protected with secure authentication and password hashing.</p>
            </div>
            
            <div class="info-card">
                <h3>📊 Analytics</h3>
                <p>Track your progress and performance trends over time with detailed analytics.</p>
            </div>
        </div>
    </div>
</body>
</html>
