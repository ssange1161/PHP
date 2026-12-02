<?php
$title   = Cleaner::str($_POST['title'] ?? '');
$author  = Cleaner::str($_POST['author'] ?? '');
$pubyear = Cleaner::uint($_POST['pubyear'] ?? 0);
$price   = round((float) str_replace(',', '.', Cleaner::str($_POST['price'] ?? '0')), 2);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $title !== '' && $author !== '' && $pubyear > 0 && $price > 0
    && Eshop::addItemToCatalog(new Book($title, $author, $price, $pubyear))) {
    header('Location: /admin/add_item_to_catalog');
    exit;
}
?>
<h1>Товар не добавлен</h1>
<p>Проверьте данные (название, автор, год, цена &gt; 0) и <a href='/admin/add_item_to_catalog'>повторите попытку</a>.</p>
