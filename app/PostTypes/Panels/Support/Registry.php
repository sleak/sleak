<?php

namespace App\PostTypes\Panels\Support;

use ArrayObject;

final class Registry
{
    private const STORE_KEY = self::class . ':store';

    /**
     * Register a panel ID for footer rendering on this request.
     */
    public static function register(int $id): void
    {
        if ($id <= 0) {
            return;
        }

        $store = static::store();
        $store[$id] = true;
    }

    /**
     * All registered panel IDs for this request.
     *
     * @return list<int>
     */
    public static function all(): array
    {
        if (! app()->bound(self::STORE_KEY)) {
            return [];
        }

        return array_map('intval', array_keys((array) app(self::STORE_KEY)));
    }

    private static function store(): ArrayObject
    {
        if (! app()->bound(self::STORE_KEY)) {
            app()->instance(self::STORE_KEY, new ArrayObject());
        }

        return app(self::STORE_KEY);
    }
}
