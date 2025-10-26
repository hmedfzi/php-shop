<?php

namespace Activities\Admin\Market;

use Activities\Admin\Admin;
use Database\Database;


class Order extends Admin
{


    public function index()
    {
        $db = new Database();
        $orders = $db->select("SELECT
            orders.*,
            users.email as user
            FROM 
                orders 
                JOIN
                users
                ON
                orders.user_id = users.id
                ")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/order/index.php';
    }

    public function show($id)
    {
        $db = new Database();
        $order =  $db->select('SELECT 
        orders.*, 
        (SELECT email FROM users WHERE orders.user_id = users.id) AS user, 
        (SELECT `address` FROM `addresses` WHERE orders.address_id = addresses.id) AS address, 
        (SELECT `tracking_code` FROM payments WHERE orders.payment_id = payments.id) AS trackingCode, 
        (SELECT `name` FROM deliveries WHERE deliveries.id = orders.delivery_id) AS deliveryName, 
        (SELECT `code` FROM discounts WHERE orders.discount_id = discounts.id) AS code 
        FROM 
        orders WHERE id = ?', [$id])->fetch();

        require_once BASE_PATH . '/template/admin/market/order/show.php';
 
    }

    public function items($orderId)
    {
        $db = new Database();

        $items =  $db->select('SELECT order_items.*,(SELECT `name` FROM products WHERE order_items.product_id = products.id) AS product_name FROM order_items WHERE order_id = ?', [$orderId])->fetchAll();
        require_once BASE_PATH . '/template/admin/market/order/items.php';
    }
}
