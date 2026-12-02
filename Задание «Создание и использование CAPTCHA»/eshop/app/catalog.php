<h1>Каталог товаров</h1>
<p class='admin'><a href='admin'>админка</a></p>
<p>Товаров в <a href='basket'>корзине</a>: <?= Basket::count() ?></p>
<table>
<tr>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>В корзину</th>
</tr>
<?php foreach (Eshop::getItemsFromCatalog() as $item): ?>
<tr>
	<td><?= htmlspecialchars($item->title) ?></td>
	<td><?= htmlspecialchars($item->author) ?></td>
	<td><?= $item->pubyear ?></td>
	<td><?= number_format($item->price, 2, '.', ' ') ?></td>
	<td><a href='/add_item_to_basket?id=<?= $item->id ?>'>В корзину</a></td>
</tr>
<?php endforeach; ?>
</table>
