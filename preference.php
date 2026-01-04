<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['theme'])) {
    $selectedTheme = $_POST['theme'];
    
    setcookie('theme', $selectedTheme, time() + (86400 * 30), '/');
    
    $successMessage = "Theme changed to " . ucfirst($selectedTheme) . " mode successfully!";
    
    $_COOKIE['theme'] = $selectedTheme;
}

$currentUserTheme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

$pageBackgroundColor = ($currentUserTheme === 'dark') ? '#1a1a1a' : '#f5f5f5';
$pageTextColor = ($currentUserTheme === 'dark') ? '#ffffff' : '#333333';
$cardBackgroundColor = ($currentUserTheme === 'dark') ? '#2d2d2d' : '#ffffff';
$navbarBackgroundColor = ($currentUserTheme === 'dark') ? '#2d2d2d' : '#667eea';
$navbarTextColor = '#ffffff';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preferences - Student Grade Portal</title>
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
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .preference-card {
            background: <?php echo $cardBackgroundColor; ?>;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .preference-card h2 {
            font-size: 28px;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 15px;
            font-size: 18px;
            font-weight: 500;
        }
        
        .theme-options {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .theme-option {
            flex: 1;
            min-width: 200px;
        }
        
        .theme-option input[type="radio"] {
            display: none;
        }
        
        .theme-option label {
            display: block;
            padding: 20px;
            border: 2px solid #ddd;
            border-radius: 10px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
            position: relative;
        }
        
        .theme-option input[type="radio"]:checked + label {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        }
        
        .theme-option label:hover {
            border-color: #667eea;
            transform: translateY(-2px);
        }
        
        .theme-preview {
            width: 100%;
            height: 80px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .theme-light {
            background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
            border: 1px solid #ddd;
        }
        
        .theme-dark {
            background: linear-gradient(135deg, #2d2d2d 0%, #1a1a1a 100%);
            border: 1px solid #444;
        }
        
        .theme-name {
            font-size: 16px;
            font-weight: 600;
            color: <?php echo $pageTextColor; ?>;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
        }
        
        .current-theme {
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
        <div class="preference-card">
            <h2>User Preferences</h2>
            
            <?php if ($successMessage): ?>
                <div class="success"><?php echo $successMessage; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Select Theme: 
                        <span class="current-theme">Current: <?php echo ucfirst($currentUserTheme); ?></span>
                    </label>
                    
                    <div class="theme-options">
                        <div class="theme-option">
                            <input type="radio" id="light" name="theme" value="light" 
                                   <?php echo ($currentUserTheme === 'light') ? 'checked' : ''; ?>>
                            <label for="light">
                                <div class="theme-preview theme-light"></div>
                                <span class="theme-name">☀️ Light Mode</span>
                            </label>
                        </div>
                        
                        <div class="theme-option">
                            <input type="radio" id="dark" name="theme" value="dark" 
                                   <?php echo ($currentUserTheme === 'dark') ? 'checked' : ''; ?>>
                            <label for="dark">
                                <div class="theme-preview theme-dark"></div>
                                <span class="theme-name">🌙 Dark Mode</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <button type="submit">Save Preferences</button>
            </form>
        </div>
    </div>
</body>
</html>
