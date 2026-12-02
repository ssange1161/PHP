<?php
class Eshop{
    private static ?PDO $db = null;

    /* ---------- Инициализация ---------- */
    static function init(array $db): void{
        $dsn = "mysql:host={$db['HOST']};dbname={$db['NAME']};charset=utf8mb4";
        self::$db = new PDO($dsn, $db['USER'], $db['PASS'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    /** Вызов хранимой процедуры. Возвращает строки (если есть) и закрывает курсор. */
    private static function call(string $proc, array $params = []): array{
        $marks = implode(',', array_fill(0, count($params), '?'));
        $st = self::$db->prepare("CALL $proc($marks)");
        $st->execute(array_values($params));
        $rows = $st->columnCount() ? $st->fetchAll() : [];
        $st->closeCursor();
        return $rows;
    }

    /* ---------- Каталог ---------- */
    static function addItemToCatalog(Book $book): bool{
        try {
            self::call('spAddItemToCatalog', [$book->title, $book->author, $book->price, $book->pubyear]);
            return true;
        } catch (PDOException $e) {
            error_log(date('d-m-Y H:i:s') . ' - ' . $e->getMessage() . "\n", 3, ERROR_LOG);
            return false;
        }
    }
    private static function rowToBook(array $r): Book{
        return new Book($r['title'], $r['author'], (float)$r['price'], (int)$r['pubyear'],
                        (int)$r['id'], (int)($r['quantity'] ?? 1));
    }
    static function getItemsFromCatalog(): IteratorIterator{
        return new IteratorIterator(new ArrayIterator(array_map([self::class, 'rowToBook'], self::call('spGetCatalog'))));
    }

    /* ---------- Корзина ---------- */
    static function addItemToBasket(int $id): void{ Basket::add($id); }
    static function removeItemFromBasket(int $id): void{ Basket::remove($id); }
    /** Товары корзины (Book с заполненным quantity) */
    static function getItemsFromBasket(): IteratorIterator{
        $items = Basket::items();
        $books = [];
        if ($items) {
            foreach (self::call('spGetItemsForBasket', [implode(',', array_keys($items))]) as $r) {
                $r['quantity'] = $items[(int)$r['id']] ?? 1;
                $books[] = self::rowToBook($r);
            }
        }
        return new IteratorIterator(new ArrayIterator($books));
    }

    /* ---------- Заказы ---------- */
    static function saveOrder(Order $order): bool{
        $items = Basket::items();
        if (!$items) return false;
        $order->id = Basket::orderId();
        $order->created = time();
        try {
            self::$db->beginTransaction();
            self::call('spSaveOrder', [$order->id, $order->customer, $order->email, $order->phone,
                                       $order->address, $order->created]);
            foreach ($items as $itemId => $qty) {
                self::call('spSaveOrderedItems', [$order->id, $itemId, $qty]);
            }
            self::$db->commit();
        } catch (PDOException $e) {
            if (self::$db->inTransaction()) self::$db->rollBack();
            error_log(date('d-m-Y H:i:s') . ' - ' . $e->getMessage() . "\n", 3, ERROR_LOG);
            return false;
        }
        Basket::create();   // очистить корзину и выдать новый order-id
        return true;
    }
    /** Итератор заказов (Order), в items - Book с quantity */
    static function getOrders(): IteratorIterator{
        $orders = [];
        foreach (self::call('spGetOrders') as $r) {
            $o = new Order($r['customer'], $r['email'], $r['phone'], $r['address'], $r['order_id'], (int)$r['created']);
            $o->items = array_map([self::class, 'rowToBook'], self::call('spGetOrderedItems', [$r['order_id']]));
            $orders[] = $o;
        }
        return new IteratorIterator(new ArrayIterator($orders));
    }

    /* ---------- Пользователи ---------- */
    static function createHash(string $password): string{
        return password_hash($password, PASSWORD_DEFAULT);
    }
    static function userAdd(User $user): bool{
        try {
            self::call('spSaveAdmin', [$user->login, self::createHash($user->password), $user->email, time()]);
            return true;
        } catch (PDOException $e) {
            error_log(date('d-m-Y H:i:s') . ' - ' . $e->getMessage() . "\n", 3, ERROR_LOG);
            return false;
        }
    }
    /** Есть ли пользователь с таким логином */
    static function userCheck(User $user): bool{
        return (bool) self::call('spGetAdmin', [$user->login]);
    }
    /** Пользователь из БД (с хэшем пароля) или пустой User, если не найден */
    static function userGet(User $user): User{
        $r = self::call('spGetAdmin', [$user->login]);
        return $r ? new User($r[0]['login'], $r[0]['password'], $r[0]['email'], (int)$r[0]['created']) : new User();
    }
    /** Проверка логина/пароля */
    static function userVerify(User $user): bool{
        $db = self::userGet($user);
        return $db->login !== '' && password_verify($user->password, $db->password);
    }

    /* ---------- Сессия администратора ---------- */
    static function isAdmin(): bool{
        return isset($_SESSION['admin']);
    }
    static function logIn(User $user): void{
        session_regenerate_id(true);
        $_SESSION['admin'] = $user->login;
    }
    static function logOut(): void{
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) session_destroy();
    }
}
