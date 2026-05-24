<?php
// 6. Database Connection Pooling Readiness (Scale Strategy)
// Currently, dbConfig::createPDO() creates a fresh connection per request. Design it to support pooling later:




// app/Core/DatabasePool.php (future-proof)
class DatabasePool {
    private static $connections = [];
    private static $maxConnections = 10;
    
    public static function getConnection() {
        // For now, return a single PDO
        // Later, rotate through a pool of reusable connections
        if (empty(self::$connections)) {
            self::$connections[] = (new dbConfig())->createPDO();
        }
        return self::$connections[0];
    }
}

// Usage in bootstrap:
$pdo = DatabasePool::getConnection();