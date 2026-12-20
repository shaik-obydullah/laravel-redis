# Laravel Redis Demo

A basic Laravel application configured to use [Redis](https://redis.io/) for cache, sessions, and queues, with a small demo endpoint.

## Requirements

- PHP 8.2+
- Composer
- Redis server
- PHP Redis extension (`phpredis`) **or** Predis (`composer require predis/predis`)

## Setup

1. Install PHP dependencies:

   ```bash
   composer install
   ```

2. Copy the environment file and generate an app key (if needed):

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Configure Redis in `.env` (defaults are provided):

   ```env
   REDIS_CLIENT=phpredis
   REDIS_HOST=127.0.0.1
   REDIS_PASSWORD=null
   REDIS_PORT=6379

   CACHE_STORE=redis
   SESSION_DRIVER=redis
   QUEUE_CONNECTION=redis
   ```

   If you prefer Predis instead of the PHP extension, install it and set `REDIS_CLIENT=predis`:

   ```bash
   composer require predis/predis
   ```

4. Start a Redis server (example with Docker):

   ```bash
   docker run --rm -p 6379:6379 redis:alpine
   ```

5. Run the application:

   ```bash
   php artisan serve
   ```

## Redis Demo

Visit [`/redis-demo`](http://localhost:8000/redis-demo) to exercise basic Redis usage:

- Stores and retrieves a value via Laravel's cache API (`Cache::put` / `Cache::get`) backed by Redis
- Increments a visit counter in Redis-backed cache (`Cache::increment`)
- Writes and reads a key directly through the `Redis` facade

The endpoint returns JSON showing the cached greeting, the current visit count, and the value read directly from Redis.

Implementation: [`app/Http/Controllers/RedisDemoController.php`](app/Http/Controllers/RedisDemoController.php), route registered in [`routes/web.php`](routes/web.php).

## Testing

```bash
php artisan test
```

> Note: running the Redis demo endpoint requires a reachable Redis server at the configured host/port.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
