<?php

namespace Activities\Admin\Content;

use Activities\Admin\Admin;
use Database\Database;


class Comment extends Admin
{

    public function index()
    {
        $db = new Database();
        $comments = $db->select("SELECT
            comments.*,
            users.name AS username,
            products.name AS product
            FROM
                comments 
            JOIN
                users ON comments.user_id = users.id
            JOIN
                products ON comments.product_id = products.id;")->fetchAll();
        
        foreach($comments as $comment)
        {
            if($comment->status == "unseen")
            {
                $db->update('comments', $comment->id, ['status'], ['seen']);
            }
        }
        require_once BASE_PATH . '/template/admin/content/comment/index.php';
    }

    public function show($id)
    {
        $db = new Database();
        $comment = $db->select("SELECT
            comments.*,
            users.name AS username,
            products.name AS product
            FROM
                comments 
            JOIN
                users ON comments.user_id = users.id
            JOIN
                products ON comments.product_id = products.id
            WHERE comments.id = ?", [$id])->fetch();

        $replies = $db->select("SELECT
            comments.*,
            users.name AS username,
            products.name AS product
            FROM
                comments 
            JOIN
                users ON comments.user_id = users.id
            JOIN
                products ON comments.product_id = products.id
            WHERE comments.parent_id = ?", [$id])->fetchAll();  
        require_once BASE_PATH . '/template/admin/content/comment/show.php';
    }


    public function changeStatus($id)
    {
        $db = new Database();
        $comment = $db->select("SELECT * FROM `comments` WHERE id = ?", [$id])->fetch();
        if($comment->status == 'seen'){
            $value = ['approved'];
        }elseif($comment->status == 'approved'){
            $value = ['seen'];
        }
        $db->update('comments', $id, ['status'], $value);
        flash('success', 'وضعیت نظر با موفقیت تغییر کرد');
        $this->redirect('admin/content/comment');
    }

    public function reply($request, $id)
    {
       $db = new Database();
       $comment = $db->select("SELECT * FROM `comments` WHERE id=?", [$id])->fetch();
       $request = [
        'body' => $request['reply'],
        'parent_id' => $id,
        'status' => 'seen',
        'user_id' => 1,
        'product_id' =>$comment->product_id
    ];
    $db->insert('comments', array_keys($request), $request);
    flash('success', 'پاسخ با موفقیت ثبت شد.');
    $this->redirect('admin/content/comment');
    }
}
