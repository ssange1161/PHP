<?php
$user = new User(
    Cleaner::str($_POST['login'] ?? ''),
    (string)($_POST['password'] ?? ''),
    Cleaner::str($_POST['email'] ?? '')
);
$ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user->login !== '' && $user->password !== ''
    && filter_var($user->email, FILTER_VALIDATE_EMAIL) && !Eshop::userCheck($user)) {
    $ok = Eshop::userAdd($user);
}
?>
<?php if ($ok): ?>
	<h1>Пользователь добавлен</h1>
<?php else: ?>
	<h1>Пользователь не добавлен</h1>
	<p>Проверьте данные: логин должен быть уникальным, email корректным.</p>
<?php endif; ?>
<p><a href='/admin/create_user'>Добавить ещё</a> | <a href='/admin'>Назад в админку</a></p>
