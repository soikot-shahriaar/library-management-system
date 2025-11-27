<?php
/**
 * Database Configuration
 * Library Management System
 */

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_NAME', 'library_management');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application configuration
define('APP_NAME', 'Library Management System');
define('APP_VERSION', '1.0.0');

// Dynamically detect BASE_URL from current request, removing port numbers
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Remove port number from host (e.g., localhost:8080 -> localhost)
    $host = preg_replace('/:\d+$/', '', $host);
    
    $project_name = 'library-management-system'; // Default fallback
    
    // Method 1: Try to detect from document root path
    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
        $config_file = str_replace('\\', '/', __DIR__);
        
        // Calculate relative path from document root to config directory
        $relative_path = str_replace($doc_root, '', $config_file);
        $relative_path = trim($relative_path, '/');
        
        // Extract project name (first directory in path)
        if (!empty($relative_path)) {
            $path_parts = explode('/', $relative_path);
            if (!empty($path_parts[0])) {
                $project_name = $path_parts[0];
            }
        }
    }
    
    // Method 2: Fallback to SCRIPT_NAME if document root method didn't work
    if ($project_name === 'library-management-system' && !empty($_SERVER['SCRIPT_NAME'])) {
        $script_path = dirname($_SERVER['SCRIPT_NAME']);
        $script_path = trim($script_path, '/');
        if (!empty($script_path)) {
            $path_parts = explode('/', $script_path);
            if (!empty($path_parts[0])) {
                $project_name = $path_parts[0];
            }
        }
    }
    
    // Construct BASE_URL without port
    $base_url = $protocol . '://' . $host . '/' . $project_name . '/';
    
    define('BASE_URL', $base_url);
}

// Security configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('PASSWORD_MIN_LENGTH', 6);

// Pagination configuration
define('BOOKS_PER_PAGE', 10);
define('USERS_PER_PAGE', 15);

/**
 * Database Connection Class
 */
class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $charset = DB_CHARSET;
    private $pdo;
    
    /**
     * Get database connection
     */
    public function getConnection() {
        $this->pdo = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
        } catch(PDOException $exception) {
            error_log("Connection error: " . $exception->getMessage());
            die("Database connection failed. Please check your database configuration.");
        }
        
        return $this->pdo;
    }
}

/**
 * Get database instance
 */
function getDB() {
    static $database = null;
    if ($database === null) {
        $database = new Database();
    }
    return $database->getConnection();
}
?>

