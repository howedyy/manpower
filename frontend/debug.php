<!DOCTYPE html>
<html>
<head>
    <title>Debug Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            margin: 0;
            padding: 50px;
            text-align: center;
        }
        .test-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin: 20px auto;
            max-width: 600px;
        }
    </style>
</head>
<body>
    <div class="test-box">
        <h1 style="color: #333;">🔥 DEBUG TEST - BASIC HTML</h1>
        <p><strong>If you see this, HTML is working!</strong></p>
        <p>Current time: <span id="time"><?php echo date('Y-m-d H:i:s'); ?></span></p>
    </div>

    <div class="test-box">
        <h2 style="color: #e74c3c;">PHP Status</h2>
        <p>PHP Version: <?php echo PHP_VERSION; ?></p>
        <p>Server: <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></p>
        <p>Document Root: <?php echo $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown'; ?></p>
        <p>Current File: <?php echo __FILE__; ?></p>
    </div>

    <div class="test-box">
        <h2 style="color: #3498db;">File System Test</h2>
        <p>Current Directory: <?php echo getcwd(); ?></p>
        <p>Header exists: <?php echo file_exists('../header.php') ? '✅ YES' : '❌ NO'; ?></p>
        <p>Auth exists: <?php echo file_exists('../includes/auth.php') ? '✅ YES' : '❌ NO'; ?></p>
    </div>

    <div class="test-box">
        <h2 style="color: #9b59b6;">Session Test</h2>
        <?php
        session_start();
        $_SESSION['test'] = 'working';
        echo "<p>Session ID: " . session_id() . "</p>";
        echo "<p>Session working: " . ($_SESSION['test'] === 'working' ? '✅ YES' : '❌ NO') . "</p>";
        ?>
    </div>

    <div class="test-box">
        <h2>Next Steps</h2>
        <p>If you see all this content, the server is working fine!</p>
        <p><a href="supervisor_dashboard.php" style="color: #e74c3c; text-decoration: none; font-weight: bold;">→ Try Supervisor Dashboard Again</a></p>
    </div>

    <script>
        console.log('🚀 JavaScript is working!');
        alert('👋 If you see this alert, everything is loading!');
    </script>
</body>
</html> 