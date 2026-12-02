<?php
class Book{
    public function __construct(
        public string $title = '',
        public string $author = '',
        public float $price = 0,
        public int $pubyear = 0,
        public int $id = 0,
        public int $quantity = 1
    ){}
}
