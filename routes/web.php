<?php

//---------------------------------------------------App---------------------------------------------------
uri('/', 'activities\Home\Home', 'index');
uri('/product/{id}', 'activities\Home\Home', 'product');
uri('/product/comment', 'activities\Home\Home', 'comment', 'POST');
uri('/cart/add', 'activities\Home\Home', 'addToCart', 'POST');
uri('/cart', 'activities\Home\Home', 'cart');
uri('/cart/delete', 'activities\Home\Home', 'deleteFromCart', 'POST');

uri('/login-register', 'activities\Auth\Auth', 'loginRegister');
uri('/otp-verify', 'activities\Auth\Auth', 'otpVerifyView');
uri('/otp-verify-store', 'activities\Auth\Auth', 'otpVerifyStore', 'POST');
uri('/login-register-store', 'activities\Auth\Auth', 'loginRegisterStore', 'POST');





//---------------------------------------------------Admin Panel---------------------------------------------------
//---------------------Dashboard---------------------
uri('admin', 'activities\Admin\Dashboard', 'index');

//---------------------Market---------------------
//product cateogires
uri('admin/market/product-category', 'activities\Admin\market\productCategory', 'index');
uri('admin/market/product-category/create', 'activities\Admin\market\productCategory', 'create');
uri('admin/market/product-category/store', 'activities\Admin\market\productCategory', 'store', 'POST');
uri('admin/market/product-category/change-status/{id}', 'activities\Admin\market\productCategory', 'changeStatus');
uri('admin/market/product-category/delete/{id}', 'activities\Admin\market\productCategory', 'delete');
uri('admin/market/product-category/edit/{id}', 'activities\Admin\market\productCategory', 'edit');
uri('admin/market/product-category/update/{id}', 'activities\Admin\market\productCategory', 'update', 'POST');

//brands
uri('admin/market/brand', 'activities\Admin\market\Brand', 'index');
uri('admin/market/brand/create', 'activities\Admin\market\Brand', 'create');
uri('admin/market/brand/store', 'activities\Admin\market\Brand', 'store', 'POST');
uri('admin/market/brand/change-status/{id}', 'activities\Admin\market\Brand', 'changeStatus');
uri('admin/market/brand/delete/{id}', 'activities\Admin\market\Brand', 'delete');
uri('admin/market/brand/edit/{id}', 'activities\Admin\market\Brand', 'edit');
uri('admin/market/brand/update/{id}', 'activities\Admin\market\Brand', 'update', 'POST');

//products
uri('admin/market/product', 'activities\Admin\market\Product', 'index');
uri('admin/market/product/show/{id}', 'activities\Admin\market\Product', 'show');
uri('admin/market/product/create', 'activities\Admin\market\Product', 'create');
uri('admin/market/product/store', 'activities\Admin\market\Product', 'store', 'POST');
uri('admin/market/product/change-status/{id}', 'activities\Admin\market\Product', 'changeStatus');
uri('admin/market/product/delete/{id}', 'activities\Admin\market\Product', 'delete');
uri('admin/market/product/edit/{id}', 'activities\Admin\market\Product', 'edit');
uri('admin/market/product/update/{id}', 'activities\Admin\market\Product', 'update', 'POST');

//gallery
uri('admin/market/{product_id}/gallery', 'activities\Admin\market\Gallery', 'index');
uri('admin/market/{product_id}/gallery/create', 'activities\Admin\market\Gallery', 'create');
uri('admin/market/{product_id}/gallery/store', 'activities\Admin\market\Gallery', 'store' ,'POST');
uri('admin/market/{product_id}/gallery/store', 'activities\Admin\market\Gallery', 'store' ,'POST');
uri('admin/market/{product_id}/gallery/store', 'activities\Admin\market\Gallery', 'store' ,'POST');
uri('admin/market/gallery/delete/{id}', 'activities\Admin\market\Gallery', 'delete');

//store
uri('admin/market/store', 'activities\Admin\market\Store', 'index');
uri('admin/market/store/edit/{productId}', 'activities\Admin\market\Store', 'edit');
uri('admin/market/store/update/{productId}', 'activities\Admin\market\Store', 'update', 'POST');
uri('admin/market/store/add-form/{productId}', 'activities\Admin\market\Store', 'addForm');
uri('admin/market/store/add/{productId}', 'activities\Admin\market\Store', 'add', 'POST');

//category-attribute
uri('admin/market/category-attribute', 'activities\Admin\market\CategoryAttribute', 'index');
uri('admin/market/category-attribute/create', 'activities\Admin\market\CategoryAttribute', 'create');
uri('admin/market/category-attribute/store', 'activities\Admin\market\CategoryAttribute', 'store', 'POST');
uri('admin/market/category-attribute/edit/{id}', 'activities\Admin\market\CategoryAttribute', 'edit');
uri('admin/market/category-attribute/update/{id}', 'activities\Admin\market\CategoryAttribute', 'update', 'POST');
uri('admin/market/category-attribute/delete/{id}', 'activities\Admin\market\CategoryAttribute', 'delete');

//category-attribute-value
uri('admin/market/category-attribute-value/{category-attribute}', 'activities\Admin\market\CategoryAttributeValue', 'index');
uri('admin/market/category-attribute-value/{category-attribute}/create', 'activities\Admin\market\CategoryAttributeValue', 'create');
uri('admin/market/category-attribute-value/{category-attribute}/store', 'activities\Admin\market\CategoryAttributeValue', 'store', 'POST');
uri('admin/market/category-attribute-value/{category-attribute}/edit/{id}', 'activities\Admin\market\CategoryAttributeValue', 'edit');
uri('admin/market/category-attribute-value/{category-attribute}/update/{id}', 'activities\Admin\market\CategoryAttributeValue', 'update', 'POST');
uri('admin/market/category-attribute-value/delete/{id}', 'activities\Admin\market\CategoryAttributeValue', 'delete');

//payment
uri('admin/market/payment/', 'activities\Admin\market\Payment', 'index');

//delivery
uri('admin/market/delivery', 'activities\Admin\market\Delivery', 'index');
uri('admin/market/delivery/create', 'activities\Admin\market\Delivery', 'create');
uri('admin/market/delivery/store', 'activities\Admin\market\Delivery', 'store', 'POST');
uri('admin/market/delivery/edit/{id}', 'activities\Admin\market\Delivery', 'edit');
uri('admin/market/delivery/update/{id}', 'activities\Admin\market\Delivery', 'update', 'POST');
uri('admin/market/delivery/delete/{id}', 'activities\Admin\market\Delivery', 'delete');

//discount
uri('admin/market/discount', 'activities\Admin\market\Discount', 'index');
uri('admin/market/discount/create', 'activities\Admin\market\Discount', 'create');
uri('admin/market/discount/store', 'activities\Admin\market\Discount', 'store', 'POST');
uri('admin/market/discount/edit/{id}', 'activities\Admin\market\Discount', 'edit');
uri('admin/market/discount/update/{id}', 'activities\Admin\market\Discount', 'update', 'POST');
uri('admin/market/discount/delete/{id}', 'activities\Admin\market\Discount', 'delete');

//order
uri('admin/market/order', 'activities\Admin\market\Order', 'index');
uri('admin/market/order/show/{id}', 'activities\Admin\market\Order', 'show');
uri('admin/market/order/items/{orderId}', 'Activities\Admin\Market\Order', 'items');


//---------------------Content---------------------
//post cateogires
uri('admin/content/post-category', 'activities\Admin\Content\PostCategory', 'index');
uri('admin/content/post-category/create', 'activities\Admin\Content\PostCategory', 'create');
uri('admin/content/post-category/store', 'activities\Admin\Content\PostCategory', 'store', 'POST');
uri('admin/content/post-category/change-status/{id}', 'activities\Admin\Content\PostCategory', 'changeStatus');
uri('admin/content/post-category/delete/{id}', 'activities\Admin\Content\PostCategory', 'delete');
uri('admin/content/post-category/edit/{id}', 'activities\Admin\Content\PostCategory', 'edit');
uri('admin/content/post-category/update/{id}', 'activities\Admin\Content\PostCategory', 'update', 'POST');

//---------------------Content---------------------
//post cateogires
uri('admin/content/post-category', 'activities\Admin\Content\PostCategory', 'index');
uri('admin/content/post-category/create', 'activities\Admin\Content\PostCategory', 'create');
uri('admin/content/post-category/store', 'activities\Admin\Content\PostCategory', 'store', 'POST');
uri('admin/content/post-category/change-status/{id}', 'activities\Admin\Content\PostCategory', 'changeStatus');
uri('admin/content/post-category/delete/{id}', 'activities\Admin\Content\PostCategory', 'delete');
uri('admin/content/post-category/edit/{id}', 'activities\Admin\Content\PostCategory', 'edit');
uri('admin/content/post-category/update/{id}', 'activities\Admin\Content\PostCategory', 'update', 'POST');

//posts
uri('admin/content/post', 'activities\Admin\Content\Post', 'index');
uri('admin/content/post/create', 'activities\Admin\Content\Post', 'create');
uri('admin/content/post/store', 'activities\Admin\Content\Post', 'store', 'POST');
uri('admin/content/post/change-status/{id}', 'activities\Admin\Content\Post', 'changeStatus');
uri('admin/content/post/change-commentable/{id}', 'activities\Admin\Content\Post', 'changeCommentable');
uri('admin/content/post/delete/{id}', 'activities\Admin\Content\Post', 'delete');
uri('admin/content/post/edit/{id}', 'activities\Admin\Content\Post', 'edit');
uri('admin/content/post/update/{id}', 'activities\Admin\Content\Post', 'update', 'POST');

//comments
uri('admin/content/comment', 'activities\Admin\Content\Comment', 'index');
uri('admin/content/comment/show/{id}', 'activities\Admin\Content\Comment', 'show');
uri('admin/content/comment/change-status/{id}', 'activities\Admin\Content\Comment', 'changeStatus');
uri('admin/content/comment/reply/{id}', 'activities\Admin\Content\Comment', 'reply', 'POST');

//banners
uri('admin/content/banner', 'activities\Admin\Content\Banner', 'index');
uri('admin/content/banner/create', 'activities\Admin\Content\Banner', 'create');
uri('admin/content/banner/store', 'activities\Admin\Content\Banner', 'store', 'POST');
uri('admin/content/banner/delete/{id}', 'activities\Admin\Content\Banner', 'delete');
uri('admin/content/banner/edit/{id}', 'activities\Admin\Content\Banner', 'edit');
uri('admin/content/banner/update/{id}', 'activities\Admin\Content\Banner', 'update', 'POST');

//faqs
uri('admin/content/faq', 'activities\Admin\Content\Faq', 'index');
uri('admin/content/faq/create', 'activities\Admin\Content\Faq', 'create');
uri('admin/content/faq/store', 'activities\Admin\Content\Faq', 'store', 'POST');
uri('admin/content/faq/delete/{id}', 'activities\Admin\Content\Faq', 'delete');
uri('admin/content/faq/edit/{id}', 'activities\Admin\Content\Faq', 'edit');
uri('admin/content/faq/update/{id}', 'activities\Admin\Content\Faq', 'update', 'POST');

//menus
uri('admin/content/menu', 'activities\Admin\Content\Menu', 'index');
uri('admin/content/menu/create', 'activities\Admin\Content\Menu', 'create');
uri('admin/content/menu/store', 'activities\Admin\Content\Menu', 'store', 'POST');
uri('admin/content/menu/delete/{id}', 'activities\Admin\Content\Menu', 'delete');
uri('admin/content/menu/edit/{id}', 'activities\Admin\Content\Menu', 'edit');
uri('admin/content/menu/update/{id}', 'activities\Admin\Content\Menu', 'update', 'POST');

//users
uri('admin/user/user', 'activities\Admin\User\User', 'index');
uri('admin/user/user/edit/{id}', 'activities\Admin\User\User', 'edit');
uri('admin/user/user/update/{id}', 'activities\Admin\User\User', 'update', 'POST');

//Settings  
uri('admin/setting/setting', 'activities\Admin\Setting\Setting', 'index');
uri('admin/setting/setting/edit/{id}', 'activities\Admin\Setting\Setting', 'edit');
uri('admin/setting/setting/update/{id}', 'activities\Admin\Setting\Setting', 'update', 'POST');



echo '404 - not found!!!';
exit;
