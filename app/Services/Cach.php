<?php
// 7. Cache Layer Abstraction (Performance Scaling)
// Design a cache interface (no implementation needed yet):





// app/Services/Cache.php (new)
interface CacheInterface
{
    public function get($key);
    public function set($key, $value, $ttl = 3600);
    public function delete($key);
}

class FileCacheService implements CacheInterface
{
    // Simple file-based cache for now
}

class RedisCacheService implements CacheInterface
{
    // Redis cache for production (swap in later)
}
