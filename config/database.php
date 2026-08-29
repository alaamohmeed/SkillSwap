<?php
/**
 * SkillSwap — Database Configuration & Connection
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'skillswap');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getDBConnection() {
    static $pdo = null;
    
    if ($pdo !== null) {
        return $pdo;
    }
    
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // If database does not exist, try auto-initializing it if SQL file is found
        if ($e->getCode() == 1049) {
            try {
                $rootDsn = "mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET;
                $rootPdo = new PDO($rootDsn, DB_USER, DB_PASS);
                $sqlPath = __DIR__ . '/../database/skillswap.sql';
                if (file_exists($sqlPath)) {
                    $sql = file_get_contents($sqlPath);
                    $rootPdo->exec($sql);
                    
                    // Reconnect to newly created database
                    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                    return $pdo;
                }
            } catch (Exception $initEx) {
                die("<div style='font-family:sans-serif;padding:30px;max-width:600px;margin:50px auto;border:1px solid #e2e8f0;border-radius:12px;background:#fff8f8;color:#991b1b;'>
                    <h2>Database Connection Error</h2>
                    <p>Could not connect to MySQL. Please ensure MySQL is started in XAMPP and the database <code>skillswap</code> is imported via phpMyAdmin.</p>
                    <p><small>Error details: " . htmlspecialchars($initEx->getMessage()) . "</small></p>
                </div>");
            }
        }
        
        die("<div style='font-family:sans-serif;padding:30px;max-width:600px;margin:50px auto;border:1px solid #e2e8f0;border-radius:12px;background:#fff8f8;color:#991b1b;'>
            <h2>Database Connection Error</h2>
            <p>Could not connect to MySQL database <strong>skillswap</strong> on <strong>" . DB_HOST . "</strong>.</p>
            <p>Please check that MySQL is running in your XAMPP Control Panel and database credentials are correct.</p>
            <p><small>Error details: " . htmlspecialchars($e->getMessage()) . "</small></p>
        </div>");
    }
}

// Global accessor
$pdo = getDBConnection();
