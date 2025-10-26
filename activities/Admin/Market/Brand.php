<?php

namespace Activities\Admin\Market;

use Activities\Admin\Admin;
use Database\Database;


class Brand extends Admin
{


    public function index()
    {
        $db = new Database();
        $brands = $db->select("SELECT *FROM brands")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/brand/index.php';
    }

    public function create()
    {
        $db = new Database();
        require_once BASE_PATH . '/template/admin/market/brand/create.php';
    }

    public function store($request)
    {
        $db = new Database();
        if ($request['logo']['tmp_name']) {
            $request['logo'] = $this->saveImage($request['logo'], 'market-brand-images');
            $db->insert('brands', array_keys($request), $request);
            flash('success', ' برند با موفقیت ایجاد شد.');
            $this->redirect('admin/market/brand');
        } else {
            flash('validation-error', 'فیلد تصویراجباری میباشد.');
            $this->redirectBack();;
        }
    }

    public function delete($id)
    {
        $db = new Database();
        $brand = $db->select("SELECT * FROM `brands` WHERE id = ?", [$id])->fetch();
        if($brand->logo)
        {
            $this->removeImage($brand->logo);
        }
        $db->delete('brands', $id);
        flash('success', ' برند با موفقیت حذف شد.');
        $this->redirectBack();
    }

    public function edit($id)
    {
        $db =new Database();
        $brand = $db->select('SELECT * FROM `brands` WHERE id = ?', [$id])->fetch();
        require_once BASE_PATH . '/template/admin/market/brand/edit.php';
    }

    public function update($request, $id)
    {
        $db = new Database();
        $brand = $db->select('SELECT * FROM brands WHERE id = ?', [$id])->fetch();
        if($request['logo']['tmp_name'] != null)
        {
            $this->removeImage($brand->logo);
            $request['logo'] = $this->saveImage($request['logo'], 'content-brand-images');
        }
        else
        {
            unset($request['logo']);
        }
        $db->update('brands', $id , array_keys($request), $request);
        flash('success', 'برند با موفقیت ویرایش شد.');

        $this->redirect('admin/market/brand');

    }


}
