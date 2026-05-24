<?php
// 4. Event/Metric Tracking (Business Insights)
// Track important actions that reveal system health:



// app/Services/MetricsService.php (new)
class MetricsService
{
    public static function recordEvent($event, $data = [])
    {
        Logger::info("Event: $event", $data);
        // Also send to external metrics service (Datadog, New Relic)
    }
}

// Usage in AuthServices:
MetricsService::recordEvent('user_signup', ['username' => $username, 'timestamp' => time()]);

// Usage in PostRepository:
MetricsService::recordEvent('post_published', ['post_id' => $id, 'user_id' => $userId]);
