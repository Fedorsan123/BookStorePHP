<?php
$items = Eshop::getItemsFromBasket();
$total = 0;
?>
<p>Вернуться в <a href='/catalog'>каталог</a></p>
<h1>Ваша корзина</h1>

<?php if (!$items): ?>
    <p>Корзина пуста.</p>
<?php else: ?>
<table>
<tr>
    <th>N п/п</th>
    <th>Название</th>
    <th>Автор</th>
    <th>Год издания</th>
    <th>Цена, руб.</th>
    <th>Количество</th>
    <th>Удалить</th>
</tr>
<?php
$i = 1;
foreach ($items as $row):
    $book = $row['book'];
    $qty  = $row['quantity'];
    $sum  = $book->price * $qty;
    $total += $sum;
?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($book->title) ?></td>
    <td><?= htmlspecialchars($book->author) ?></td>
    <td><?= htmlspecialchars($book->pubyear) ?></td>
    <td><?= htmlspecialchars($book->price) ?></td>
    <td><?= (int)$qty ?></td>
    <td>
        <form action="/remove_item_from_basket" method="post">
            <input type="hidden" name="id" value="<?= (int)$book->id ?>">
            <input type="submit" value="Удалить">
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>

<p>Всего товаров в корзине на сумму: <?= $total ?> руб.</p>

<div style="text-align:center">
    <input type="button" value="Оформить заказ!"
                      onclick="location.href='/create_order'" />
</div>
<?php endif; ?>
