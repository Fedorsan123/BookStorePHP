<?php
$id = isset($_POST['id']) ? Cleaner::uint($_POST['id']) : 0;

if ($id > 0) {
    Eshop::addItemToBasket($id, 1);
}

header('Location: /catalog');
exit;
