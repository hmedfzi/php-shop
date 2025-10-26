<?php


session_start();
date_default_timezone_set("Asia/Tehran");

//autoload
spl_autoload_register(function ($className) {
    $path = BASE_PATH . DIRECTORY_SEPARATOR . 'lib' . DIRECTORY_SEPARATOR;
    $className = str_replace('\\', DIRECTORY_SEPARATOR, $className);
    include $path . $className . '.php';
});

//--------------------------require app--------------------------
require_once 'activities/Home/Home.php';





//--------------------------require database--------------------------
require_once 'database/Database.php';


//--------------------------require admin--------------------------
require_once 'activities/Admin/Admin.php';
require_once 'activities/Admin/Dashboard.php'; 
//market
require_once 'activities/Admin/Market/ProductCategory.php'; 
require_once 'activities/Admin/Market/Brand.php'; 
require_once 'activities/Admin/Market/Product.php'; 
require_once 'activities/Admin/Market/Gallery.php'; 
require_once 'activities/Admin/Market/Store.php'; 
require_once 'activities/Admin/Market/CategoryAttribute.php'; 
require_once 'activities/Admin/Market/CategoryAttributeValue.php'; 
require_once 'activities/Admin/Market/Payment.php'; 
require_once 'activities/Admin/Market/Delivery.php'; 
require_once 'activities/Admin/Market/Discount.php'; 
require_once 'activities/Admin/Market/Order.php'; 
//content
require_once 'activities/Admin/content/PostCategory.php'; 
require_once 'activities/Admin/content/Post.php'; 
require_once 'activities/Admin/content/Comment.php'; 
require_once 'activities/Admin/content/Banner.php'; 
require_once 'activities/Admin/content/Faq.php'; 
require_once 'activities/Admin/content/Menu.php'; 
//users
require_once 'activities/Admin/User/User.php'; 
//settings
require_once 'activities/Admin/Setting/Setting.php'; 

//require Auth
require_once 'activities/Auth/Auth.php';


//helpers
require_once 'helpers/helper.php';


//routing
require_once 'routes/web.php';
