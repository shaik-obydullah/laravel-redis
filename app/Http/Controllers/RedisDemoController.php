<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class RedisDemoController extends Controller
{
    /**
     * Demonstrate basic Redis usage in Laravel.
     */
    public function __invoke(): JsonResponse
    {
        // Cache API (backed by Redis when CACHE_STORE=redis)
        Cache::put('redis_demo:greeting', 'Hello from Redis cache!', 60);
        $greeting = Cache::get('redis_demo:greeting');

        $visits = Cache::increment('redis_demo:visits');

        // Direct Redis connection
        Redis::set('redis_demo:direct', 'stored-via-redis-facade');
        $direct = Redis::get('redis_demo:direct');

        return response()->json([
            'cache' => [
                'greeting' => $greeting,
                'visits' => $visits,
            ],
            'redis' => [
                'direct' => $direct,
            ],
        ]);
    }
}
