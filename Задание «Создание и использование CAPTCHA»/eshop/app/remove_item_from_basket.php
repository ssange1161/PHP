<?php
Eshop::removeItemFromBasket(Cleaner::uint($_GET['id'] ?? 0));
header('Location: /basket');
exit;
