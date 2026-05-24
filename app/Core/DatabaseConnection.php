<?php
// 2. Database Query Instrumentation (Performance Tracking)
// Wrap PDO::prepare() to measure query execution time:


// app/Core/DatabaseConnection.php (enhancement)
class PDO_Instrumented
{
    public function prepare($sql)
    {
        return new PdoStatementInstrumented($this->pdo->prepare($sql), $sql);
    }
}

class PdoStatementInstrumented
{
    public function execute($params = [])
    {
        $start = microtime(true);
        $result = $this->stmt->execute($params);
        $time = microtime(true) - $start;
        Logger::query($this->sql, $time);
        return $result;
    }
}
