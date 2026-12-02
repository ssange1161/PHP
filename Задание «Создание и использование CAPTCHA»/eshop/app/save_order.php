<?php
$order = new Order(
    Cleaner::str($_POST['customer'] ?? ''),
    Cleaner::str($_POST['email'] ?? ''),
    Cleaner::str($_POST['phone'] ?? ''),
    Cleaner::str($_POST['address'] ?? '')
);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $order->customer === '' || $order->address === ''
    || !filter_var($order->email, FILTER_VALIDATE_EMAIL) || $order->phone === ''): ?>
	<h1>Заказ не оформлен</h1>
	<p>Заполните все поля корректно и <a href='/create_order'>повторите попытку</a>.</p>
<?php elseif (Eshop::saveOrder($order)): ?>
	<h1>Ваш заказ принят</h1>
	<p>Номер заказа: <b><?= htmlspecialchars($order->id) ?></b>. Мы свяжемся с вами.</p>
	<p><a href='/catalog'>Вернуться в каталог</a></p>
<?php else: ?>
	<h1>Заказ не оформлен</h1>
	<p>Корзина пуста или произошла ошибка. <a href='/catalog'>Вернуться в каталог</a></p>
<?php endif; ?>
