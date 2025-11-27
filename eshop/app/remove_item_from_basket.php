<?php
$id = isset($_POST['id']) ? Cleaner::uint($_POST['id']) : 0;

if ($id > 0) {
    Eshop::removeItemFromBasket($id);
}

header('Location: /basket');
exit;
