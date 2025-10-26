<?php

namespace Activities\Admin\Market;

use Activities\Admin\Admin;
use Database\Database;


class CategoryAttributeValue  extends Admin
{


    public function index($id)
    {
        $db = new Database();
        $attribute = $db->select("SELECT * FROM `category_attributes` WHERE id = ?" , [$id])->fetch();
        $values = $db->select("SELECT
                category_attribute_values.*,
                products.name AS productName
            FROM
                category_attribute_values 
            JOIN
                products ON category_attribute_values.product_id = products.id;")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/category-attribute-value/index.php';
    }

    public function create($id)
    {
        $db = new Database();
        $attribute = $db->select("SELECT * FROM `category_attributes` WHERE id = ?" , [$id])->fetch();
        $products = $db->select("SELECT * FROM `products`")->fetchAll();
        require_once BASE_PATH . '/template/admin/market/category-attribute-value/create.php';
    }

    public function store($request, $id)
    {
        $db = new Database();
        $attribute = $db->select("SELECT * FROM `category_attributes` WHERE id = ?" , [$id])->fetch();
        $value = [
            "value" => $request['value'],
            "increase" => $request['increase']
        ];
        $value = json_encode($value);
        $db->insert('category_attribute_values', ['product_id', 'category_attribute_id', 'value', 'type'], [$request['product_id'], $attribute->id, $value, $request['type']]);
        flash('success', ' مقدار ویژگی با موفقیت ایجاد شد.');
        $this->redirect('admin/market/category-attribute-value/' . $attribute->id);
    }

    public function delete($id)
    {
        $db = new Database();
        $db->delete('category_attribute_values', $id);
        flash('success', ' مقدار با موفقیت حذف شد.');
        $this->redirectBack();
    }

    public function edit($attribute_id, $id) 
    {
        $db = new Database();
        $products = $db->select("SELECT * FROM `products`")->fetchAll();
        $attribute = $db->select('SELECT * FROM category_attributes WHERE id = ?', [$attribute_id])->fetch();
        $value = $db->select('SELECT * FROM category_attribute_values WHERE id = ?', [$id])->fetch();
        require_once BASE_PATH . '/template/admin/market/category-attribute-value/edit.php';
    }

    public function update($request, $attribute_id, $id)
    {
        $db = new Database();
        $value = [
            "value" => $request['value'],
            "increase" => $request['increase']
        ];
        $value = json_encode($value);
        $db->update('category_attribute_values', $id, ['product_id', 'category_attribute_id', 'type', 'value'], [$request['product_id'], $attribute_id, $request['type'], $value]);
        flash('success', 'ویژگی با موفقیت ویرایش شد.');

        $this->redirect('admin/market/category-attribute-value/' . $attribute_id);
    }
}
