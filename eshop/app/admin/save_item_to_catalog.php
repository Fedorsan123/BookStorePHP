<?php
$title   = Cleaner::str($_POST['title'] ?? '');
$author  = Cleaner::str($_POST['author'] ?? '');
$pubyear = Cleaner::uint($_POST['pubyear'] ?? 0);
$price   = Cleaner::uint($_POST['price'] ?? 0);

if ($title && $author && $pubyear && $price) {
    $book = new Book(null, $title, $author, $price, $pubyear);
    if (Eshop::addItemToCatalog($book)) {
        header('Location: /admin/add_item_to_catalog');
        exit;
    } else {
        $msg = 'Ошибка при добавлении товара.';
    }
} else {
    $msg = 'Заполните все поля формы.';
}
?>
<h1>Добавить товар в каталог</h1>
<p><?= htmlspecialchars($msg) ?></p>
<p><a href="/admin/add_item_to_catalog">Назад</a></p>
