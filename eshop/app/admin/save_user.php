<?php
$login    = Cleaner::str($_POST['login'] ?? '');
$password = Cleaner::str($_POST['password'] ?? '');
$email    = Cleaner::str($_POST['email'] ?? '');

if ($login && $password && $email) {
    $user = new User($login, $password, $email);
    if (Eshop::userAdd($user)) {
        ?>
        <h1>Пользователь создан</h1>
        <p>Теперь вы можете войти в админку по адресу <a href="/enter">/enter</a>.</p>
        <?php
        exit;
    } else {
        $msg = 'Ошибка при создании пользователя.';
    }
} else {
    $msg = 'Заполните все поля формы.';
}
?>
<h1>Ошибка</h1>
<p><?= htmlspecialchars($msg) ?></p>
<p><a href="/admin/create_user">Вернуться к форме</a></p>
