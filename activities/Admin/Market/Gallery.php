<?php

namespace Activities\Admin\Market;

use Activities\Admin\Admin;
use Database\Database;


class Gallery extends Admin
{


    public function index($id)
    {
        $db = new Database();
        $product = $db->select("SELECT * FROM `products` WHERE id = ? ", [$id])->fetch();
        $galleries = $db->select("SELECT * FROM `galleries`")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/gallery/index.php';
    }

    public function create($id)
    {
        $db = new Database();
        $product = $db->select("SELECT * FROM `products` WHERE id = ? ", [$id])->fetch();
        require_once BASE_PATH . '/template/admin/market/gallery/create.php';
    }

    public function store($request, $id)
    {
        $db = new Database();
        if ($request['url']['tmp_name']) {
            $request['url'] = $this->saveImage($request['url'], 'market-product-gallery-images');
            $db->insert('galleries', ['url', 'product_id'], [$request['url'], $id]);
            flash('success', ' تصویر با موفقیت ایجاد شد.');
            $this->redirect('admin/market/' . $id . '/gallery');
        } else {
            flash('validation-error', 'فیلد تصویراجباری میباشد.');
            $this->redirectBack();;
        }
    }

    public function delete($id)
    {
        $db = new Database();
        $gallery = $db->select("SELECT * FROM `galleries` WHERE id = ?", [$id])->fetch();
        if($gallery->url)
        {
            $this->removeImage($gallery->url);
        }
        $db->delete('galleries', $id);
        flash('success', ' تصویر با موفقیت حذف شد.');
        $this->redirectBack();
    }


}
