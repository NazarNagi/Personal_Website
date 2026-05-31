<?php
// 1. Structured Logging (Foundation for Monitoring)
// Currently, errors are only caught and redirected. Add a Logger service that captures:

// All exceptions with stack traces
// Database query execution times (slow query detection)
// User actions (login, post creation, media upload)
// Performance metrics

// app/Services/Logger.php (new)
class Logger
{
    // Define where to save the log files
    private static $logFile = __DIR__ . '/../../logs/app.log';
    public static function info($message, $context = [])
    {
        self::writeLog('INFO', $message, $context);
    }
    public static function error($message, $context = [])
    {
        self::writeLog('ERROR', $message, $context);
    }
    private static function writeLog($level, $message, $context)
    {
        // Ensure the logs directory exists
        $logDir = dirname(self::$logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        // 1. Format the date and time
        $timestamp = date('Y-m-d H:i:s');

        // 2. Convert the context array into a readable JSON string
        $contextString = !empty($context) ? json_encode($context) : '';

        // 3. Create the log entry string
        $logEntry = "[$timestamp] [$level] $message $contextString" . PHP_EOL;

        // 4. Append it to the log file (Creates the file if it doesn't exist)
        file_put_contents(self::$logFile, $logEntry, FILE_APPEND);
    }
}