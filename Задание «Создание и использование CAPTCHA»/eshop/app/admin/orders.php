<h1>Поступившие заказы:</h1>
<a href='/admin'>Назад в админку</a>
<hr>
<?php foreach (Eshop::getOrders() as $order): $total = 0; $n = 0; ?>
<h2>Заказ номер: <?= htmlspecialchars($order->id) ?></h2>
<p><b>Заказчик</b>: <?= htmlspecialchars($order->customer) ?></p>
<p><b>Email</b>: <?= htmlspecialchars($order->email) ?></p>
<p><b>Телефон</b>: <?= htmlspecialchars($order->phone) ?></p>
<p><b>Адрес доставки</b>: <?= htmlspecialchars($order->address) ?></p>
<p><b>Дата размещения заказа</b>: <?= date('d.m.Y H:i', $order->created) ?></p>

<h3>Купленные товары:</h3>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
</tr>
<?php foreach ($order->items as $item): $total += $item->price * $item->quantity; ?>
<tr>
	<td><?= ++$n ?></td>
	<td><?= htmlspecialchars($item->title) ?></td>
	<td><?= htmlspecialchars($item->author) ?></td>
	<td><?= $item->pubyear ?></td>
	<td><?= number_format($item->price, 2, '.', ' ') ?></td>
	<td><?= $item->quantity ?></td>
</tr>
<?php endforeach; ?>
</table>
<p>Всего товаров в заказе на сумму: <?= number_format($total, 2, '.', ' ') ?> руб.</p>
<hr>
<?php endforeach; ?>
