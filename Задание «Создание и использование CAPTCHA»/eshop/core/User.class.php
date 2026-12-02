<?php
class User{
    public function __construct(
        public string $login = '',
        public string $password = '',   // при чтении из БД - хэш
        public string $email = '',
        public int $created = 0
    ){}
}
