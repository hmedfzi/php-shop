<?php

namespace Activities\Admin\Market;

use Activities\Admin\Admin;
use Database\Database;


class Discount extends Admin
{


    public function index()
    {
        $db = new Database();
        $discounts = $db->select("SELECT discounts.*, users.email AS user FROM discounts LEFT JOIN users ON discounts.user_id = users.id")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/discount/index.php';
    }

    public function create()
    {
        $db = new Database();
        $users = $db->select("SELECT * FROM `users`")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/discount/create.php';
    }
    
    public function store($request)
    {
        $db = new Database();
        //fix time
        $startTime = substr($request['start_date'], 0, 10);
        $request['start_date'] = date('Y-m-d H:i:s', (int)$startTime);
        $endTime = substr($request['end_date'], 0, 10);
        $request['end_date'] = date('Y-m-d H:i:s', (int)$endTime);

        $db->insert('discounts', array_keys($request), $request);


        flash('success', 'کد تخفیف با موفقیت ایجاد شد.');
        $this->redirect('admin/market/discount');
    }

    public function delete($id)
    {
        $db = new Database();
        $db->delete("discounts", $id);
        flash('success', ' کد تخفیف با موفقیت حذف شد.');
        $this->redirectBack();
    }

    public function edit($id)
    {
        $db = new Database();
        $users = $db->select("SELECT * FROM `users`")->fetchAll();
        $discount = $db->select("SELECT * FROM `discounts` WHERE id = ?", [$id])->fetch();
        require_once BASE_PATH . '/template/admin/market/discount/edit.php';
    }

    public function update($request, $id)
    {
        $db = new Database();

        //fix time
        $startTime = substr($request['start_date'], 0, 10);
        $request['start_date'] = date('Y-m-d H:i:s', (int)$startTime);
        $endTime = substr($request['end_date'], 0, 10);
        $request['end_date'] = date('Y-m-d H:i:s', (int)$endTime);

        $request['user_id'] = $request['type'] == 0 ? "" : $request['user_id'];
        $db->update('discounts', $id, array_keys($request), $request);
        flash('success', 'کد تخفیف با موفقیت حذف شد.');
        $this->redirect('admin/market/discount');
    }
}
