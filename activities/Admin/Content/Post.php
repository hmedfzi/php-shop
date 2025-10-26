<?php

namespace Activities\Admin\Content;

use Activities\Admin\Admin;
use Database\Database;


class Post extends Admin
{


    public function index()
    {
        
        $db = new Database();
        // $posts = $db->select("select * from `posts`")->fetchAll();
        $posts = $db->select("SELECT
            posts.*,
            users.name AS user_name,
            post_categories.name AS category_name
            FROM
                posts 
            JOIN
                users ON posts.user_id = users.id
            JOIN
                post_categories ON posts.post_category_id = post_categories.id;")->fetchAll();

        require_once BASE_PATH . '/template/admin/content/post/index.php';
    }

    public function create()
    {
        $db = new Database();
        $categories = $db->select('SELECT * FROM post_categories')->fetchAll();
        require_once BASE_PATH . '/template/admin/content/post/create.php';
    }

    public function store($request)
    {
        $db = new Database();
        //fix time
        $realTime = substr($request['published_at'], 0, 10);
        $request['published_at'] = date('Y-m-d H:i:s', (int)$realTime);

        if($request['post_category_id'] != null)
        {
            $request['image'] = $this->saveImage($request['image'], 'content-post-images');
            $request['user_id'] = 1;
            $db->insert('posts' ,array_keys($request), $request);
            flash('success', 'پست جدید با موفقیت ایجاد شد.');
            $this->redirect('admin/content/post');
        }
        else
        {
            flash('validation_error', 'فیلد دسته بندی اجباری میباشد.');
            $this->redirectBack();
        }
        
    }

    public function changeStatus($id)
    {
        $db = new Database();
        $post = $db->select('SELECT * FROM posts WHERE id = ?', [$id])->fetch();
        if ($post) {
            if ($post->status == 1) {
                $db->update('posts', $id, ['status'], [2]);
            } else {
                $db->update('posts', $id, ['status'], [1]);
            }
            echo json_encode(['status' => 'ok', 'message' => 'با موفقیت انجام شد']);
            return true;
        } else {
            echo json_encode(['status' => 'failed', 'message' => 'دسته بندی پیدا نشد']);
            return false;
        }
    }
    public function changeCommentable($id)
    {
        $db = new Database();
        $post = $db->select('SELECT * FROM posts WHERE id = ?', [$id])->fetch();
        if ($post) {
            if ($post->commentable == 1) {
                $db->update('posts', $id, ['commentable'], [2]);
            } else {
                $db->update('posts', $id, ['commentable'], [1]);
            }
            echo json_encode(['status' => 'ok', 'message' => 'با موفقیت انجام شد']);
            return true;
        } else {
            echo json_encode(['status' => 'failed', 'message' => 'دسته بندی پیدا نشد']);
            return false;
        }
    }


    public function delete($id)
    {
        $db = new Database();
        $post = $db->select("SELECT * FROM `posts` WHERE id = ?", [$id])->fetch();
        if($post->image)
        {
            $this->removeImage($post->image);
        }
        $db->delete('posts', $id);
        flash('success', 'پست با موفقیت حذف شد.');
        $this->redirectBack();
    }

    public function edit($id)
    {
        $db =new Database();
        $post = $db->select('SELECT * FROM posts WHERE id = ?', [$id])->fetch();
        $categories = $db->select('SELECT * FROM post_categories')->fetchAll();
        require_once BASE_PATH . '/template/admin/content/post/edit.php';
    }

    public function update($request, $id)
    {
        $db = new Database();

        //fix time
        $realTime = substr($request['published_at'], 0, 10);
        $request['published_at'] = date('Y-m-d H:i:s', (int)$realTime);

        if($request['post_category_id'] != null)
        {  
            if($request['image']['tmp_name'] != null)
            {
                $post = $db->select('SELECT * FROM posts WHERE id = ?', [$id])->fetch();
                $this->removeImage($post->image);
                $request['image'] = $this->saveImage($request['image'], 'content-post-images');
            }
            else
            {
                unset($request['image']);
            }
            $db->update('posts', $id , array_keys($request), $request);
            flash('success', 'پست با موفقیت ویرایش شد.');

            $this->redirect('admin/content/post');
        }
        else
        {
            flash('validation_error', 'فیلد دسته بندی اجباری میباشد.');
            $this->redirectBack();
        }
        

    }


}
