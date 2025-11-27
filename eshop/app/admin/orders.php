<?php
$orders = Eshop::getOrders();
?>
<h1>Поступившие заказы:</h1>
<a href='/admin'>Назад в админку</a>
<hr>

<?php foreach ($orders as $order): ?>
    <h2>Заказ номер: <?= htmlspecialchars($order->id) ?></h2>
    <p><b>Заказчик</b>: <?= htmlspecialchars($order->customer) ?></p>
    <p><b>Email</b>: <?= htmlspecialchars($order->email) ?></p>
    <p><b>Телефон</b>: <?= htmlspecialchars($order->phone) ?></p>
    <p><b>Адрес доставки</b>: <?= htmlspecialchars($order->address) ?></p>
    <p><b>Дата размещения заказа</b>: <?= htmlspecialchars($order->created) ?></p>

    <h3>Купленные товары:</h3>
    <?php $items = Eshop::getOrderedItems($order->id); ?>
    <?php if ($items): ?>
        <table>
        <tr>
            <th>N п/п</th>
            <th>Название</th>
            <th>Автор</th>
            <th>Год издания</th>
            <th>Цена, руб.</th>
            <th>Количество</th>
        </tr>
        <?php
        $i = 1;
        $total = 0;
        foreach ($items as $item):
            $sum = $item['price'] * $item['quantity'];
            $total += $sum;
        ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($item['title']) ?></td>
                <td><?= htmlspecialchars($item['author']) ?></td>
                <td><?= htmlspecialchars($item['pubyear']) ?></td>
                <td><?= htmlspecialchars($item['price']) ?></td>
                <td><?= (int)$item['quantity'] ?></td>
            </tr>
        <?php endforeach; ?>
        </table>
        <p>Всего товаров в заказе на сумму: <?= $total ?> руб.</p>
    <?php else: ?>
        <p>В этом заказе нет позиций.</p>
    <?php endif; ?>
    <hr>
<?php endforeach; ?>
