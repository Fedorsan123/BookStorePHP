<?php
?>
<h1>Создание администратора</h1>

<form action="/admin/save_user" method="post">
    <p>Логин: <input type="text" name="login" required></p>
    <p>Пароль: <input type="password" name="password" required></p>
    <p>Email: <input type="email" name="email" required></p>
    <p><button type="submit">Создать</button></p>
</form>

<p><a href="/enter">Перейти к странице входа</a></p>
