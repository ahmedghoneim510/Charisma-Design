<?php

# Made By : Hima Sami and Ahmed Ghoneim
namespace App\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;

trait Cacheable
{
    /**
     * Cache prefix for the entity
     */
    protected static string $cachePrefix;

    /**
     * Default cache TTL in seconds
     */
    protected static int $cacheTTL = 3600;

    /**
     * Generate dynamic cache key with custom parameters
     *
     * @param string $type Cache type (list, item, custom)
     * @param array $params Parameters to include in cache key
     * @return string
     */
    protected function generateCacheKey(string $type, array $params = []): string
    {
        $keyParts = [static::$cachePrefix, $type];

        foreach ($params as $key => $value) {
            if (is_array($value)) {
                $value = md5(json_encode($value));
            }
            $keyParts[] = "{$key}_{$value}";
        }

        return implode(':', $keyParts);
    }

    /**
     * Generate cache key for paginated list with optional filters
     *
     * @param int $page
     * @param int $perPage
     * @param string $orderBy
     * @param array $filters Additional filters
     * @return string
     */
    protected function getListCacheKey(int $page, int $perPage, string $orderBy, array $filters = []): string
    {
        $params = [
            'page' => $page,
            'per' => $perPage,
            'order' => strtolower($orderBy),
        ];

        if (!empty($filters)) {
            $params['filters'] = md5(json_encode($filters));
        }

        return $this->generateCacheKey('list', $params);
    }

    /**
     * Generate cache key for single item
     *
     * @param mixed $id
     * @return string
     */
    protected function getItemCacheKey($id): string
    {
        return $this->generateCacheKey('item', ['id' => $id]);
    }

    /**
     * Generate custom cache key with suffix and optional params
     *
     * @param string $suffix
     * @param array $params
     * @return string
     */
    protected function getCustomCacheKey(string $suffix, array $params = []): string
    {
        return $this->generateCacheKey($suffix, $params);
    }

    /**
     * Remember value in cache with optional tags (for Redis/Memcached)
     *
     * @param string $key
     * @param callable $callback
     * @param int|null $ttl
     * @param array $tags
     * @return mixed
     */
    protected function rememberCache(string $key, callable $callback, ?int $ttl = null, array $tags = [])
    {
        $ttl = $ttl ?? static::$cacheTTL;

        if ($this->supportsTags() && !empty($tags)) {
            return Cache::tags($tags)->remember($key, $ttl, $callback);
        }

        return Cache::remember($key, $ttl, $callback);
    }

    /**
     * Forget specific cache key
     *
     * @param string $key
     * @param array $tags
     * @return bool
     */
    protected function forgetCache(string $key, array $tags = []): bool
    {
        if ($this->supportsTags() && !empty($tags)) {
            return Cache::tags($tags)->forget($key);
        }

        return Cache::forget($key);
    }

    /**
     * Put value in cache
     *
     * @param string $key
     * @param mixed $value
     * @param int|null $ttl
     * @param array $tags
     * @return bool
     */
    protected function putCache(string $key, $value, ?int $ttl = null, array $tags = []): bool
    {
        $ttl = $ttl ?? static::$cacheTTL;

        if ($this->supportsTags() && !empty($tags)) {
            return Cache::tags($tags)->put($key, $value, $ttl);
        }

        return Cache::put($key, $value, $ttl);
    }

    /**
     * Clear item cache by ID
     *
     * @param mixed $id
     * @param array $tags
     * @return void
     */
    protected function clearItemCache($id, array $tags = []): void
    {
        $this->forgetCache($this->getItemCacheKey($id), $tags);
    }

    /**
     * Clear list caches dynamically
     * For Redis: uses pattern matching (optimized with SCAN)
     * For others: clears common pagination combinations
     *
     * @param int $maxPages
     * @param array $perPageOptions
     * @param array $orderOptions
     * @return void
     */
    protected function clearListCaches(
        int $maxPages = 10,
        array $perPageOptions = [10, 15, 20, 25, 50, 100],
        array $orderOptions = ['asc', 'desc']
    ): void {
        $driver = config('cache.default');

        if ($driver === 'redis') {
            // Use Redis pattern matching for efficient clearing
            $pattern = static::$cachePrefix . ':list:*';
            $this->clearCacheByPattern($pattern);
        } else {
            // Fallback: Clear common combinations
            for ($page = 1; $page <= $maxPages; $page++) {
                foreach ($perPageOptions as $perPage) {
                    foreach ($orderOptions as $order) {
                        $this->forgetCache($this->getListCacheKey($page, $perPage, $order));
                    }
                }
            }
        }
    }

    /**
     * Clear all caches for this entity
     *
     * @param mixed|null $itemId
     * @param array $customKeys Additional custom cache keys to clear
     * @return void
     */
    protected function clearAllCaches($itemId = null, array $customKeys = []): void
    {
        // Clear list caches
        $this->clearListCaches();

        // Clear specific item cache if provided
        if ($itemId) {
            $this->clearItemCache($itemId);
        }

        // Clear custom cache keys
        foreach ($customKeys as $key) {
            $this->forgetCache($key);
        }
    }

    /**
     * Clear cache by pattern (optimized for Redis using SCAN)
     *
     * @param string $pattern
     * @return int Number of keys deleted
     */
    protected function clearCacheByPattern(string $pattern): int
    {
        $driver = config('cache.default');

        if ($driver !== 'redis') {
            return 0;
        }

        try {
            $redis = Redis::connection()->client();
            $deletedCount = 0;
            $cursor = null;

            // Use SCAN instead of KEYS for better performance
            do {
                $result = $redis->scan($cursor, ['MATCH' => $pattern, 'COUNT' => 100]);

                if ($result === false) {
                    break;
                }

                [$cursor, $keys] = $result;

                if (!empty($keys)) {
                    $redis->del($keys);
                    $deletedCount += count($keys);
                }
            } while ($cursor !== 0);

            return $deletedCount;
        } catch (\Exception $e) {
            // Log error and continue
            Log::warning("Cache pattern clear failed: {$e->getMessage()}");
            return 0;
        }
    }

    /**
     * Clear cache by tag (for Redis/Memcached)
     *
     * @param array $tags
     * @return bool
     */
    protected function clearCacheByTags(array $tags): bool
    {
        if (!$this->supportsTags() || empty($tags)) {
            return false;
        }

        return Cache::tags($tags)->flush();
    }

    /**
     * Check if current cache driver supports tags
     *
     * @return bool
     */
    protected function supportsTags(): bool
    {
        $driver = config('cache.default');
        return in_array($driver, ['redis', 'memcached', 'array']);
    }

    /**
     * Flush all caches for the entity prefix
     *
     * @return void
     */
    protected function flushEntityCache(): void
    {
        $pattern = static::$cachePrefix . ':*';
        $this->clearCacheByPattern($pattern);
    }
}
