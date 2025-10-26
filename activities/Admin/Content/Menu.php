<?php

namespace Activities\Admin\Content;

use Activities\Admin\Admin;
use Database\Database;


class Menu extends Admin
{


    public function index()
    {
        $db = new Database();
        $menus = $db->select("select * from `menus`")->fetchAll();
        require_once BASE_PATH . '/template/admin/content/menu/index.php';
    }

    public function create()
    {
        $db = new Database();
        $parents = $db->select("SELECT * FROM `menus` WHERE parent_id IS NULL ")->fetchAll();
        require_once BASE_PATH . '/template/admin/content/menu/create.php';
    }

    public function store($request)
    {
        
        $db = new Database();
        if($request['name'] == null || $request['url'] == null)
        {

            flash('validation-error', 'تمام مقادیر اجباری میباشند.');
            $this->redirectBack();
        }
        $db->insert('menus', array_keys(array_filter($request)), array_filter($request));
        flash('success', 'منو با موفقیت ایجاد شد.');
        $this->redirect('admin/content/menu');
    }

    public function delete($id)
    {
        $db = new Database();
        $db->delete('menus', $id);
        flash('success', 'منو با موفقیت حذف شد.');
        $this->redirectBack();
    }

    public function edit($id)
    {
        $db =new Database();
        $menu = $db->select('SELECT * FROM menus WHERE id = ?', [$id])->fetch();
        $parents = $db->select("SELECT * FROM `menus` WHERE parent_id IS NULL ")->fetchAll();
        require_once BASE_PATH . '/template/admin/content/menu/edit.php';
    }

    public function update($request, $id)
    {
        $db =new Database();
        if($request['parent_id'] == ""){
            $request['parent_id'] = null;
        }
        $db->update('menus', $id, array_keys($request), $request);
        flash('success', 'منو با موفقیت ویرایش شد.');
        $this->redirect('admin/content/menu');
        
    }

}
