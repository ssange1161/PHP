<?php
/*
    Корзина хранится в cookie "eshop" в виде JSON:
    {"order-id":"567fhgfhr6","2":1,"15":2}
    order-id - идентификатор заказа, остальные ключи - id товара => количество.
*/
class Basket{
    const COOKIE = 'eshop';
    const TTL = 2592000; // 30 дней
    private static array $basket = [];

    static function init(): void{
        if (isset($_COOKIE[self::COOKIE])) self::read();
        if (empty(self::$basket['order-id'])) self::create();
    }
    static function create(): void{
        self::$basket = ['order-id' => bin2hex(random_bytes(8))];
        self::save();
    }
    static function read(): void{
        $data = json_decode($_COOKIE[self::COOKIE] ?? '', true);
        self::$basket = [];
        if (is_array($data)) {
            foreach ($data as $k => $v) {
                if ($k === 'order-id') {
                    if (is_string($v) && preg_match('/^[0-9a-f]{16}$/', $v)) self::$basket['order-id'] = $v;
                } elseif ((int)$k > 0 && (int)$v > 0) {
                    self::$basket[(int)$k] = (int)$v;
                }
            }
        }
    }
    static function save(): void{
        $_COOKIE[self::COOKIE] = json_encode(self::$basket);
        setcookie(self::COOKIE, $_COOKIE[self::COOKIE], [
            'expires' => time() + self::TTL, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
        ]);
    }
    static function add(int $id, int $quantity = 1): void{
        if ($id <= 0 || $quantity <= 0) return;
        self::$basket[$id] = (self::$basket[$id] ?? 0) + $quantity;
        self::save();
    }
    static function remove(int $id): void{
        unset(self::$basket[$id]);
        self::save();
    }
    /** @return array<int,int> id товара => количество */
    static function items(): array{
        $items = self::$basket;
        unset($items['order-id']);
        return $items;
    }
    static function orderId(): string{
        return self::$basket['order-id'];
    }
    static function count(): int{
        return array_sum(self::items());
    }
    static function quantity(int $id): int{
        return self::$basket[$id] ?? 0;
    }
}
