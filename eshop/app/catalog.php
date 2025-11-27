<?php
$items = Eshop::getItemsFromCatalog();
$basketCount = Basket::getCount();
?>
<h1>Каталог товаров</h1>
<p class='admin'><a href='/admin'>админка</a></p>
<p>Товаров в <a href='/basket'>корзине</a>: <?= $basketCount ?></p>
<table>
<tr>
    <th>Название</th>
    <th>Автор</th>
    <th>Год издания</th>
    <th>Цена, руб.</th>
    <th>В корзину</th>
</tr>
<?php foreach ($items as $book): ?>
<tr>
    <td><?= htmlspecialchars($book->title) ?></td>
    <td><?= htmlspecialchars($book->author) ?></td>
    <td><?= htmlspecialchars($book->pubyear) ?></td>
    <td><?= htmlspecialchars($book->price) ?></td>
    <td>
        <form action="/add_item_to_basket" method="post">
            <input type="hidden" name="id" value="<?= (int)$book->id ?>">
            <input type="submit" value="Купить">
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
