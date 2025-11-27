<?php

class Eshop
{
    /** @var PDO */
    protected static $db;

    public static function init(array $config): void
    {
        if (self::$db instanceof PDO) {
            return;
        }

        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            $config['HOST'],
            $config['NAME']
        );

        self::$db = new PDO(
            $dsn,
            $config['USER'],
            $config['PASS'],
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    public static function getDb(): PDO
    {
        return self::$db;
    }

    /* КАТАЛОГ  */

    public static function addItemToCatalog(Book $book): bool
    {
        $sql = 'CALL spAddItemToCatalog(:title, :author, :price, :pubyear)';
        $stmt = self::$db->prepare($sql);
        $res = $stmt->execute([
            ':title'   => $book->title,
            ':author'  => $book->author,
            ':price'   => $book->price,
            ':pubyear' => $book->pubyear,
        ]);
        $stmt->closeCursor();
        return $res;
    }

    public static function getItemsFromCatalog(): Iterator
    {
        $sql = 'CALL spGetCatalog()';
        $stmt = self::$db->query($sql);

        $items = [];
        while ($row = $stmt->fetch()) {
            $items[] = new Book(
                $row['id'],
                $row['title'],
                $row['author'],
                $row['price'],
                $row['pubyear']
            );
        }
        $stmt->closeCursor();

        return new ArrayIterator($items);
    }

    /*КОРЗИНА*/

    public static function addItemToBasket(int $id, int $qty = 1): void
    {
        Basket::add($id, $qty);
    }

    public static function removeItemFromBasket(int $id): void
    {
        Basket::remove($id);
    }

    public static function getItemsFromBasket(): array
    {
        $basket = Basket::getItems();
        $ids = [];

        foreach ($basket as $key => $qty) {
            if ($key === 'order-id') {
                continue;
            }
            $ids[] = (int)$key;
        }

        if (!$ids) {
            return [];
        }

        $idList = implode(',', $ids);

        $sql = 'CALL spGetItemsForBasket(:ids)';
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':ids' => $idList]);

        $result = [];
        while ($row = $stmt->fetch()) {
            $id   = (int)$row['id'];
            $book = new Book(
                $row['id'],
                $row['title'],
                $row['author'],
                $row['price'],
                $row['pubyear']
            );
            $qty  = isset($basket[$id]) ? (int)$basket[$id] : 0;

            $result[] = [
                'book'     => $book,
                'quantity' => $qty,
            ];
        }
        $stmt->closeCursor();

        return $result;
    }


    public static function saveOrder(Order $order): bool
    {
        $basket = Basket::getItems();
        $items = [];

        foreach ($basket as $key => $qty) {
            if ($key === 'order-id') {
                continue;
            }
            $items[(int)$key] = (int)$qty;
        }

        if (!$items) {
            return false;
        }

        $orderId = isset($basket['order-id'])
            ? $basket['order-id']
            : bin2hex(random_bytes(8));

        $order->id = $orderId;

        try {
            self::$db->beginTransaction();

            $sql = 'CALL spSaveOrder(:order_id, :customer, :email, :phone, :address)';
            $stmt = self::$db->prepare($sql);
            $stmt->execute([
                ':order_id' => $orderId,
                ':customer' => $order->customer,
                ':email'    => $order->email,
                ':phone'    => $order->phone,
                ':address'  => $order->address,
            ]);
            $stmt->closeCursor();

            $sqlItem = 'CALL spSaveOrderedItems(:order_id, :item_id, :quantity)';
            $stmtItem = self::$db->prepare($sqlItem);

            foreach ($items as $itemId => $qty) {
                $stmtItem->execute([
                    ':order_id' => $orderId,
                    ':item_id'  => $itemId,
                    ':quantity' => $qty,
                ]);
                $stmtItem->closeCursor();
            }

            self::$db->commit();

            Basket::clear();
            return true;
        } catch (PDOException $e) {
            self::$db->rollBack();
            errors_log($e->getMessage(), $e->getFile(), $e->getLine());
            return false;
        }
    }

    public static function getOrders(): Iterator
    {
        $sql = 'CALL spGetOrders()';
        $stmt = self::$db->query($sql);

        $orders = [];
        while ($row = $stmt->fetch()) {
            $order = new Order();
            $order->id       = $row['order_id'];
            $order->customer = $row['customer'];
            $order->email    = $row['email'];
            $order->phone    = $row['phone'];
            $order->address  = $row['address'];
            $order->created  = $row['created'];
            $orders[]        = $order;
        }
        $stmt->closeCursor();

        return new ArrayIterator($orders);
    }

    public static function getOrderedItems(string $orderId): array
    {
        $sql = 'CALL spGetOrderedItems(:order_id)';
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':order_id' => $orderId]);
        $items = $stmt->fetchAll();
        $stmt->closeCursor();
        return $items;
    }


    public static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function userAdd(User $user): bool
    {
        $hash = self::createHash($user->password);
        $sql = 'CALL spSaveAdmin(:login, :password, :email)';
        $stmt = self::$db->prepare($sql);
        $res = $stmt->execute([
            ':login'    => $user->login,
            ':password' => $hash,
            ':email'    => $user->email,
        ]);
        $stmt->closeCursor();
        return $res;
    }

    public static function userGet(User $user): ?User
    {
        $sql = 'CALL spGetAdmin(:login)';
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':login' => $user->login]);
        $row = $stmt->fetch();
        $stmt->closeCursor();

        if (!$row) {
            return null;
        }

        $u = new User($row['login'], '', $row['email']);
        $u->passwordHash = $row['password'];
        return $u;
    }

    public static function userCheck(User $user): bool
    {
        $dbUser = self::userGet($user);
        if (!$dbUser || empty($dbUser->passwordHash)) {
            return false;
        }
        return password_verify($user->password, $dbUser->passwordHash);
    }

    public static function isAdmin(): bool
    {
        return !empty($_SESSION['admin']);
    }

    public static function logIn(string $login): void
    {
        $_SESSION['admin'] = $login;
    }

    public static function logOut(): void
    {
        unset($_SESSION['admin']);
    }
}
