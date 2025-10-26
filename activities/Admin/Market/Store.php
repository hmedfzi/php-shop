<?php

namespace Activities\Admin\Market;

use Activities\Admin\Admin;
use Database\Database;


class Store extends Admin
{


    public function index()
    {
        $db = new Database();
        $products = $db->select("SELECT *FROM products")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/store/index.php';
    }



    public function edit($id)
    {
        $db =new Database();
        $product = $db->select('SELECT * FROM `products` WHERE id = ?', [$id])->fetch();
        require_once BASE_PATH . '/template/admin/market/store/edit.php';
    }

    public function update($request, $id)
    {
        $db = new Database();
        $request = [
            'marketable_number' => $request['marketable_number'],
            'sold_number' => $request['sold_number'],
        ];
        $db->update('products', $id , array_keys($request), $request);
        flash('success', 'انبار با موفقیت ویرایش شد.');

        $this->redirect('admin/market/store');

    }

    public function addForm($id)
    {
        $db = new Database();
        $product = $db->select('SELECT * FROM `products` WHERE id = ?', [$id])->fetch();
        require_once BASE_PATH . '/template/admin/market/store/add.php';

    }

    public function add($request, $id)
    {
        $db = new Database();
        $product = $db->select('SELECT * FROM `products` WHERE id = ?', [$id])->fetch();
        $request['marketable_number'] = (int)$product->marketable_number + $request['marketable_number'];
        $db->update('products', $id , array_keys($request), $request);
        flash('success', 'موجودی با موفقیت ویرایش شد.');
        $this->redirect('admin/market/store');

    }



}
