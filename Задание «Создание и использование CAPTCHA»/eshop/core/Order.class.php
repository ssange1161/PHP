<?php
class Order{
    public function __construct(
        public string $customer = '',
        public string $email = '',
        public string $phone = '',
        public string $address = '',
        public string $id = '',        // идентификатор заказа (order_id)
        public int $created = 0,
        public array $items = []       // [item_id => quantity] или массив Book
    ){}
}
