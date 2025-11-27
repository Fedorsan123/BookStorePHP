<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /enter');
    exit;
}

$login    = Cleaner::str($_POST['login'] ?? '');
$password = Cleaner::str($_POST['password'] ?? '');

$user = new User($login, $password, '');

if (Eshop::userCheck($user)) {
    Eshop::logIn($login);
    header('Location: /admin');
    exit;
} else {
    ?>
    <h1>Вход в админку</h1>
    <p>Неверный логин или пароль.</p>
    <p><a href="/enter">Попробовать ещё раз</a></p>
    <?php
}
