<?php
Eshop::addItemToBasket(Cleaner::uint($_GET['id'] ?? 0));
header('Location: /catalog');
exit;
