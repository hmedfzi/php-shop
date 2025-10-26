<?php

namespace Activities\Home;

use Database\Database;

class Home
{
    public $currentDomain;
    public $basePath;
    
    function __construct()
    {
        $this->currentDomain = CURRENT_DOMAIN;
        $this->basePath = BASE_PATH;
    }

    public function index()
    {
        $db = new Database();
        $slides = $db->select("SELECT * FROM `banners` WHERE status = 1 ORDER BY created_at DESC")->fetchAll();
        $popularProducts = $db->select("SELECT * FROM `products` ORDER BY view DESC LIMIT 10")->fetchAll();
        $recommendedProducts = $db->select("SELECT * FROM `products` ORDER BY sold_number DESC LIMIT 10")->fetchAll();
        $brands = $db->select("SELECT * FROM `brands` ORDER BY created_at DESC")->fetchAll();
        require_once BASE_PATH . '/template/app/index.php';
    }

    public function product($id)
    {
        $db = new Database();
        $product = $db->select("SELECT * FROM `products` WHERE id = ? AND status = 1", [$id])->fetch();
        $db->update('products', $id, ['view'], [$product->view + 1]);   

        $categories = $this->gettAllCategories($product->product_category_id);
        $galleryImages = $db->select("SELECT * FROM `galleries` WHERE product_id = ?", [$product->id])->fetchAll();
        $relatedProducts = $db->select("SELECT * FROM `products` WHERE product_category_id = ? AND id != ?", [$product->product_category_id, $product->id])->fetchAll();

        $comments = $this->getComments($id);
       
        require_once BASE_PATH . '/template/app/product.php';
    }

    public function comment($request)
    {
        if(isset($_SESSION['user'])){
            $db = new Database();
            $request['user_id'] = $_SESSION['user'];
            $request['parent_id'] = $request['parent_id'] == 0 ? null : $request['parent_id'];
            $db->insert('comments', array_keys($request), $request);

            $this->redirect('product/' . $request['product_id']);
        }
        
    }

    public function addToCart($request)
    {
        if(isset($_SESSION['user']))
        {
            $db = new Database();
            $userId = $_SESSION['user'];
            $productId = $request['product_id'];
            $qty = $request['qty']; 
            
            $product = $db->select("SELECT price, marketable_number FROM products WHERE id  = ?", [$productId])->fetch();
            if(!$product)
            {
                $this->redirectBack();
            }
            if($product->marketable_number < $qty)
            {
                flash('cart-error', 'موجودی محصول کافی نمیباشد.');
                $this->redirectBack();
            }

            $totalPrice = $product->price * $qty;
            $cart = $db->select("SELECT * FROM carts WHERE user_id = ? AND status = 1", [$userId])->fetch();
            if(!$cart)
            {
                $cartId = $db->insert('carts', ['user_id', 'status', 'expire_at', 'total_price', 'total_off_price', 'discount_status'], [$userId, 1, date('Y-m-d H:i:s', strtotime('+1 day')), 0, 0, 2]);
            }else
            {
                $cartId = $cart->id;
            }

            $cartItem = $db->select('select * from cart_items where cart_id = ? and product_id = ?', [$cartId, $productId])->fetch();
            if($cartItem)
            {
                $newQty = $cartItem->qty + $qty;
                if($product->marketable_number < $newQty)
                {
                flash('cart-error', 'موجودی محصول کافی نمیباشد.');
                $this->redirectBack();
                }

                $newTotalPrice = $newQty * $product->price;
                $db->update('cart_items', $cartItem->id, ['qty', 'total_price'], [$newQty, $newTotalPrice]);
            }
            else
            {
                $db->insert('cart_items', ['user_id', 'cart_id', 'qty', 'total_price', 'product_id'], [$userId, $cartId, $qty, $totalPrice, $productId]);
            }

            $cartTotal = $db->select('SELECT SUM(total_price) as total FROM cart_items where cart_id = ?', [$cartId])->fetch()->total;
            $db->update('carts', $cartId, ['total_price'], [$cartTotal]);
            flash('cart-success', 'محصول با موفقیت به سبد خرید اضافه شد.');
            $this->redirectBack();
        }
        else
        {
            $this->redirectBack();
        }
    }

    public function cart()
    {
        if(!isset($_SESSION['user'])){
            $this->redirect('login-register');
            return;
        }
        $userId = $_SESSION['user'];
        $db = new Database();

        $cart = $db->select("SELECT * FROM carts WHERE user_id = ? and status = 1", [$userId])->fetch();
        $cartItems = [];
        if($cart){
            $cartItems = $db->select("SELECT ci.*, p.name, p.price, p.image from cart_items ci join products p on ci.product_id = p.id where ci.cart_id = ?", [$cart->id])->fetchAll();

        }
        require_once BASE_PATH . '/template/app/cart.php';
    }

    public function deleteFromCart($request)
    {

        if(isset($request['cart_item_id']) && isset($_SESSION['user']))
        {
            $db = new Database();

            $itemId = $request['cart_item_id'];
            $userId = $_SESSION['user'];

            $db->delete('cart_items', $itemId);

            $cart = $db->select('select id from carts where user_id = ? and status = 1', [$userId])->fetch();
            if($cart)
            {
                $cartId = $cart->id;
                $remaininItems = $db->select("select count(*) as count from cart_items where cart_id = ?", [$cartId])->fetch()->count;

                if($remaininItems > 0 )
                {
                    $cartTotalResult = $db->select("select sum(total_price) as total from cart_items where cart_id = ?", [$cartId])->fetch();
                    $cartTotal = $cartTotalResult->total !== null ? $cartTotalResult->total : 0;
                    $db->update('carts', $cartId, ['total_price'], $cartTotal);
                }
                else
                {
                    $db->delete('carts', $cartId);
                }

                flash('success', 'محصول با موفقیت حذف شد.');
                $this->redirectBack();
            }

        }
        else
        {
            flash('error', 'خطا در حذف');
            $this->redirectBack();
        }
    }


    
    private function getComments($product_id, $parent_id = null)
    {
        $db = new Database();
        if($parent_id == null)
        {
            $comments = $db->select('SELECT comments.*, users.email as user FROM comments join users ON comments.user_id = users.id WHERE product_id = ? AND parent_id is NULL AND status = "approved"', [$product_id])->fetchAll();
        }
        else
        {
            $comments = $db->select('SELECT comments.*, users.email as user FROM comments join users ON comments.user_id = users.id WHERE product_id = ? AND parent_id = ? AND status = "approved"', [$product_id, $parent_id])->fetchAll();
        }

        foreach($comments as &$comment)
        {
            $comment->replies = $this->getComments($product_id, $comment->id);
        }

        return $comments;
    }


    private function gettAllCategories($categoy_id)
    {
        $db = new Database();
        $category = $db->select("SELECT * FROM `product_categories` WHERE id = ?", [$categoy_id])->fetch();
        if($category->parent_id)
        {
            $parentCategory = $this->gettAllCategories($category->parent_id);
            return array_merge($parentCategory, [$category]);
        }
        return [$category];
    }

    protected function redirect($url)
    {
        header("Location: " . trim($this->currentDomain, '/ ') . '/' . trim($url, '/ '));
        exit;
    }
    protected function redirectBack()
    {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }

}