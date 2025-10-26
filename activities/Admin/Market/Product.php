<?php

namespace Activities\Admin\Market;

use Activities\Admin\Admin;
use Database\Database;


class Product extends Admin
{


    public function index()
    {
        $db = new Database();
        $products = $db->select("SELECT *FROM products")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/product/index.php';
    }

    public function show($id)
    {
        $db = new Database();
        $product = $db->select("SELECT *FROM products WHERE id = ?" ,[$id])->fetch();
        require_once BASE_PATH . '/template/admin/market/product/show.php';
    }

    public function create()
    {
        $db = new Database();
        $categories = $db->select("SELECT * FROM product_categories")->fetchAll();
        $brands = $db->select("SELECT * FROM brands")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/product/create.php';
    }

    public function store($request)
    {
        $db = new Database();
        if ($request['image']['tmp_name']) {
            $request['image'] = $this->saveImage($request['image'], 'market-product-images');
            $db->insert('products', array_keys($request), $request);
            flash('success', ' محصول با موفقیت ایجاد شد.');
            $this->redirect('admin/market/product');
        } else {
            flash('validation-error', 'فیلد تصویراجباری میباشد.');
            $this->redirectBack();;
        }
    }

    public function delete($id)
    {
        $db = new Database();
        $product = $db->select("SELECT * FROM `products` WHERE id = ?", [$id])->fetch();
        if($product->image)
        {
            $this->removeImage($product->image);
        }
        $db->delete('products', $id);
        flash('success', ' محصول با موفقیت حذف شد.');
        $this->redirectBack();
    }

    public function edit($id)
    {
        $db =new Database();
        $product = $db->select('SELECT * FROM `products` WHERE id = ?', [$id])->fetch();
        $categories = $db->select("SELECT * FROM product_categories")->fetchAll();
        $brands = $db->select("SELECT * FROM brands")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/product/edit.php';
    }

    public function update($request, $id)
    {
        $db = new Database();
        $product = $db->select('SELECT * FROM products WHERE id = ?', [$id])->fetch();
        if($request['image']['tmp_name'] != null)
        {
            $this->removeImage($product->image);
            $request['image'] = $this->saveImage($request['image'], 'content-product-images');
        }
        else
        {
            unset($request['image']);
        }

        $db->update('products', $id , array_keys($request), $request);
        flash('success', 'محصول با موفقیت ویرایش شد.');

        $this->redirect('admin/market/product');

    }


}
