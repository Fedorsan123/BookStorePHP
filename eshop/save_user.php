<?php
require __DIR__ . '/core/init.php';


$login    = 'admin';
$password = 'admin123';
$email    = 'admin@example.com';

$user = new User($login, $password, $email);

if (Eshop::userAdd($user)) {
    echo "Администратор создан: логин = {$login}, пароль = {$password}" . PHP_EOL;
} else {
    echo "Ошибка при создании администратора" . PHP_EOL;
}
