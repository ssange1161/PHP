<?php $total = 0; $n = 0; ?>
<p>Вернуться в <a href='/catalog'>каталог</a></p>
<h1>Ваша корзина</h1>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
	<th>Удалить</th>
</tr>
<?php foreach (Eshop::getItemsFromBasket() as $item): $total += $item->price * $item->quantity; ?>
<tr>
	<td><?= ++$n ?></td>
	<td><?= htmlspecialchars($item->title) ?></td>
	<td><?= htmlspecialchars($item->author) ?></td>
	<td><?= $item->pubyear ?></td>
	<td><?= number_format($item->price, 2, '.', ' ') ?></td>
	<td><?= $item->quantity ?></td>
	<td><a href='/remove_item_from_basket?id=<?= $item->id ?>'>Удалить</a></td>
</tr>
<?php endforeach; ?>
</table>

<p>Всего товаров в корзине на сумму: <?= number_format($total, 2, '.', ' ') ?> руб.</p>

<?php if ($n): ?>
<div style="text-align:center">
	<input type="button" value="Оформить заказ!"
                      onclick="location.href='/create_order'" />
</div>
<?php endif; ?>
