<?php
/**
 * Simple Installation Script
 * Library Management System
 */

// Check if already installed
if (file_exists('config/installed.txt')) {
    die('Library Management System is already installed. Delete config/installed.txt to reinstall.');
}

$step = $_GET['step'] ?? 1;
$error = '';
$success = '';

// Step 1: Check requirements
if ($step == 1) {
    $requirements = [
        'PHP Version (>= 7.4)' => version_compare(PHP_VERSION, '7.4.0', '>='),
        'PDO Extension' => extension_loaded('pdo'),
        'PDO MySQL Extension' => extension_loaded('pdo_mysql'),
        'Config Directory Writable' => is_writable('config/'),
        'SQL Directory Readable' => is_readable('sql/')
    ];
    
    $all_met = true;
    foreach ($requirements as $requirement => $met) {
        if (!$met) $all_met = false;
    }
    
    if ($all_met && isset($_POST['continue'])) {
        header('Location: install.php?step=2');
        exit();
    }
}

// Step 2: Database setup
if ($step == 2) {
    if (isset($_POST['setup_db'])) {
        try {
            // Test database connection
            $host = $_POST['db_host'] ?? 'localhost';
            $user = $_POST['db_user'] ?? 'root';
            $pass = $_POST['db_pass'] ?? '';
            $dbname = $_POST['db_name'] ?? 'library_management';
            
            $dsn = "mysql:host=$host;charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create database if not exists
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
            $pdo->exec("USE `$dbname`");
            
            // Read and execute SQL file
            $sql = file_get_contents('sql/database_setup.sql');
            $pdo->exec($sql);
            
            // Update config file
            $config_content = file_get_contents('config/database.php');
            $config_content = str_replace("define('DB_HOST', 'localhost');", "define('DB_HOST', '$host');", $config_content);
            $config_content = str_replace("define('DB_NAME', 'library_management');", "define('DB_NAME', '$dbname');", $config_content);
            $config_content = str_replace("define('DB_USER', 'root');", "define('DB_USER', '$user');", $config_content);
            $config_content = str_replace("define('DB_PASS', '');", "define('DB_PASS', '$pass');", $config_content);
            
            file_put_contents('config/database.php', $config_content);
            
            // Mark as installed
            file_put_contents('config/installed.txt', date('Y-m-d H:i:s'));
            
            $success = 'Database setup completed successfully!';
            
        } catch (Exception $e) {
            $error = 'Database setup failed: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System - Installation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">
                            <i class="bi bi-gear"></i> Library Management System Installation
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <?php echo $success; ?>
                                <br><br>
                                <a href="index.php" class="btn btn-success">
                                    <i class="bi bi-house"></i> Go to Homepage
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($step == 1): ?>
                            <h4>Step 1: System Requirements</h4>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Requirement</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($requirements as $requirement => $met): ?>
                                        <tr>
                                            <td><?php echo $requirement; ?></td>
                                            <td>
                                                <?php if ($met): ?>
                                                    <span class="badge bg-success">✓ OK</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">✗ Failed</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <?php if ($all_met): ?>
                                <form method="post">
                                    <button type="submit" name="continue" class="btn btn-primary">
                                        <i class="bi bi-arrow-right"></i> Continue to Database Setup
                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    Please fix the failed requirements before continuing.
                                </div>
                            <?php endif; ?>
                            
                        <?php elseif ($step == 2): ?>
                            <h4>Step 2: Database Configuration</h4>
                            <form method="post">
                                <div class="mb-3">
                                    <label for="db_host" class="form-label">Database Host</label>
                                    <input type="text" class="form-control" id="db_host" name="db_host" value="localhost" required>
                                </div>
                                <div class="mb-3">
                                    <label for="db_user" class="form-label">Database Username</label>
                                    <input type="text" class="form-control" id="db_user" name="db_user" value="root" required>
                                </div>
                                <div class="mb-3">
                                    <label for="db_pass" class="form-label">Database Password</label>
                                    <input type="password" class="form-control" id="db_pass" name="db_pass" value="">
                                </div>
                                <div class="mb-3">
                                    <label for="db_name" class="form-label">Database Name</label>
                                    <input type="text" class="form-control" id="db_name" name="db_name" value="library_management" required>
                                </div>
                                <button type="submit" name="setup_db" class="btn btn-primary">
                                    <i class="bi bi-database"></i> Setup Database
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <small class="text-muted">
                        Library Management System v1.0.0
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 