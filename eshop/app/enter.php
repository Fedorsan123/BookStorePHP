<?php
?>
<h1>Вход в админку</h1>
<p>Вернуться в <a href="/catalog">каталог</a></p>

<form action="/login" method="post">
    <p>Логин: <input type="text" name="login" required></p>
    <p>Пароль: <input type="password" name="password" required></p>
    <p><button type="submit">Войти</button></p>
</form>

<p><a href="/admin/create_user">Создать администратора (если ещё не создан)</a></p>
