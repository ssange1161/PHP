<?php
$user = new User(Cleaner::str($_POST['login'] ?? ''), (string)($_POST['password'] ?? ''));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user->login !== '' && Eshop::userVerify($user)) {
    Eshop::logIn($user);
    header('Location: /admin');
    exit;
}
?>
<h1>Вход не выполнен</h1>
<p>Неверный логин или пароль. <a href='/enter'>Попробовать снова</a></p>
