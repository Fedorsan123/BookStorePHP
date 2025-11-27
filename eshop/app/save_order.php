<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /basket');
    exit;
}

$order = new Order();
$order->customer = Cleaner::str($_POST['customer'] ?? '');
$order->email    = Cleaner::str($_POST['email'] ?? '');
$order->phone    = Cleaner::str($_POST['phone'] ?? '');
$order->address  = Cleaner::str($_POST['address'] ?? '');

if ($order->customer && $order->email && $order->phone && $order->address) {
    if (Eshop::saveOrder($order)) {
        ?>
        <h1>Спасибо!</h1>
        <p>Ваш заказ принят к обработке.</p>
        <p>Вернуться в <a href="/catalog">каталог</a></p>
        <?php
    } else {
        ?>
        <h1>Ошибка</h1>
        <p>Не удалось сохранить заказ.</p>
        <p>Вернуться в <a href="/basket">корзину</a></p>
        <?php
    }
} else {
    ?>
    <h1>Ошибка</h1>
    <p>Заполните все поля формы.</p>
    <p>Вернуться в <a href="/create_order">оформление заказа</a></p>
    <?php
}
