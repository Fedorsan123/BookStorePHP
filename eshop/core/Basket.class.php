<?php

class Basket
{
    const COOKIE_NAME = 'eshop';
    const COOKIE_LIFETIME = 604800;

    protected static $items = [];

    public static function init(): void
    {
        if (isset($_COOKIE[self::COOKIE_NAME])) {
            self::read();
        } else {
            self::create();
        }
    }

    public static function add(int $id, int $qty = 1): void
    {
        if ($id <= 0 || $qty <= 0) {
            return;
        }
        if (!isset(self::$items[$id])) {
            self::$items[$id] = 0;
        }
        self::$items[$id] += $qty;
        self::save();
    }

    public static function remove(int $id): void
    {
        if (isset(self::$items[$id])) {
            unset(self::$items[$id]);
            self::save();
        }
    }

    public static function save(): void
    {
        setcookie(
            self::COOKIE_NAME,
            serialize(self::$items),
            time() + self::COOKIE_LIFETIME,
            '/'
        );
        $_COOKIE[self::COOKIE_NAME] = serialize(self::$items);
    }

    public static function create(): void
    {
        self::$items = [
            'order-id' => bin2hex(random_bytes(8)),
        ];
        self::save();
    }

    public static function read(): void
    {
        $data = @unserialize($_COOKIE[self::COOKIE_NAME]);
        if (!is_array($data) || !isset($data['order-id'])) {
            self::create();
        } else {
            self::$items = $data;
        }
    }

    public static function clear(): void
    {
        self::create();
    }

    public static function getItems(): array
    {
        return self::$items;
    }

    public static function getCount(): int
    {
        $count = 0;
        foreach (self::$items as $key => $qty) {
            if ($key === 'order-id') {
                continue;
            }
            $count += (int)$qty;
        }
        return $count;
    }
}
