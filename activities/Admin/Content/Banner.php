<?php

namespace Activities\Admin\Content;

use Activities\Admin\Admin;
use Database\Database;


class Banner extends Admin
{


    public function index()
    {
        $db = new Database();
        $banners = $db->select("select * from `banners`")->fetchAll();
        require_once BASE_PATH . '/template/admin/content/banner/index.php';
    }

    public function create()
    {
        require_once BASE_PATH . '/template/admin/content/banner/create.php';
    }

    public function store($request)
    {
        $db = new Database();
        if($request['image']['tmp_name'] != null)
        {
            $request['image'] = $this->saveImage($request['image'], 'content-banner-images');
            $db->insert('banners', array_keys($request), $request);
            flash('success', 'بنر با موفقیت ایجاد شد.');
            $this->redirect('admin/content/banner');
        }
        else
        {
            flash('validation-error', 'فیلد تصویر اجباری میباشد.');
            $this->redirectBack();
        }
    }

    public function delete($id)
    {
        $db = new Database();
        $db->delete('banners', $id);
        flash('success', 'بنر با موفقیت حذف شد.');
        $this->redirectBack();
    }

    public function edit($id)
    {
        $db =new Database();
        $banner = $db->select('SELECT * FROM banners WHERE id = ?', [$id])->fetch();
        require_once BASE_PATH . '/template/admin/content/banner/edit.php';
    }

    public function update($request, $id)
    {
        $db =new Database();
        $banner = $db->select('SELECT * FROM banners WHERE id = ?', [$id])->fetch();
        if($request['image']['tmp_name'] != null)
            {
                $this->removeImage($banner->image);
                $request['image'] = $this->saveImage($request['image'], 'content-banner-images');
            }
            else
            {
                unset($request['image']);
            }
            $request['updated_at'] = 
            $db->update('banners', $id , array_keys($request), $request);
            flash('success', 'بنر با موفقیت ویرایش شد.');

            $this->redirect('admin/content/banner');
    }

}
