<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait HasPublikasiCache
{
    /**
     * Get cache key untuk model ini
     */
    public static function getCacheKey()
    {
        return strtolower(class_basename(static::class)) . '_data';
    }

    /**
     * Clear cache saat data berubah - realtime invalidation
     */
    protected static function bootHasPublikasiCache()
    {
        static::created(function () {
            static::clearAllCache();
        });

        static::updated(function () {
            static::clearAllCache();
        });

        static::deleted(function () {
            static::clearAllCache();
        });
    }

    /**
     * Clear all cache untuk model ini
     */
    public static function clearAllCache()
    {
        $cacheKey = static::getCacheKey();
        
        // Clear paginated cache (up to 100 pages)
        for ($i = 1; $i <= 100; $i++) {
            Cache::forget($cacheKey . '_page_' . $i);
        }
        
        // Clear main cache
        Cache::forget($cacheKey);
        Cache::forget($cacheKey . '_all');
        Cache::forget($cacheKey . '_count');
    }

    /**
     * Get cached paginated data
     */
    public static function getCached($perPage = 10, $orderBy = 'tahun', $direction = 'desc')
    {
        $cacheKey = static::getCacheKey() . '_page_' . request()->get('page', 1);
        $cacheTTL = 3600; // 1 hour
        
        return Cache::remember($cacheKey, $cacheTTL, function () use ($perPage, $orderBy, $direction) {
            return static::orderBy($orderBy, $direction)->paginate($perPage);
        });
    }

    /**
     * Get all cached data
     */
    public static function getAllCached($orderBy = 'tahun', $direction = 'desc')
    {
        $cacheKey = static::getCacheKey() . '_all';
        $cacheTTL = 3600;
        
        return Cache::remember($cacheKey, $cacheTTL, function () use ($orderBy, $direction) {
            return static::orderBy($orderBy, $direction)->get();
        });
    }

    /**
     * Get cached count
     */
    public static function getCountCached()
    {
        $cacheKey = static::getCacheKey() . '_count';
        $cacheTTL = 3600;
        
        return Cache::remember($cacheKey, $cacheTTL, function () {
            return static::count();
        });
    }

    /**
     * Accessor untuk file URL yang benar
     */
    public function getFullFileUrlAttribute()
    {
        if (!$this->file_url) {
            return null;
        }
        
        // Jika sudah full URL
        if (str_starts_with($this->file_url, 'http')) {
            return $this->file_url;
        }
        
        // Jika path storage
        return url($this->file_url);
    }
}
