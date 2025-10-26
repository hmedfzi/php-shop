<?php

namespace Activities\Admin\Market;

use Activities\Admin\Admin;
use Database\Database;


class Payment extends Admin
{


    public function index()
    {
        $db = new Database();
        $payments = $db->select(
            "SELECT
            payments.*,
            users.name as username
            FROM 
                payments 
                JOIN
                users
                ON
                payments.user_id = users.id
                ")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/payment/index.php';
    }


}
