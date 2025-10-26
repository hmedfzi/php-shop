<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>ویرایش دسته بندی محصولات </title>
</head>

<body dir="rtl">

    <?php
    require_once BASE_PATH . '/template/admin/layouts/partials/header.php';
    ?>


    <section class="body-container">

        <?php
        require_once BASE_PATH . '/template/admin/layouts/partials/sidebar.php';
        ?>


        <section id="main-body" class="main-body">
            <?php
            require_once BASE_PATH . '/template/admin/layouts/partials/error.php';
            ?>
            <section class="row">
                <section class="col-12">
                    <section class="main-body-container">
                        <section class="main-body-container-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5>
                                    ویرایش دسته بندی
                                </h5>
            
                            </div>
                            <div>
                                <a href="<?= url('admin/market/product-category') ?>" class="btn btn-primary">بازکشت</a>
                            </div>
                        </section>
                        <section class="body-content">
                            <form class="row g-3" action="<?= url('admin/market/product-category/update/' . $category->id) ?>" method="POST" enctype="multipart/form-data">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">نام دسته‌بندی</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?= $category->name ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="slug" class="form-label">نامک</label>
                                    <input type="text" class="form-control" id="slug" name="slug" value="<?= $category->slug ?>">
                                </div>
                                <div class="col-md-12">
                                    <label for="description" class="form-label">توضیحات</label>
                                    <input type="text" class="form-control" id="description" name="description" value="<?= $category->description ?>">
                                </div>
    
                                <div class="col-md-6">
                                    <label for="status" class="form-label">وضعیت</label>
                                    <select class="form-select" name='status' >
                                        <option value="1" <?php if($category->status == 1) echo 'selected' ?>>فعال</option>
                                        <option value="2" <?php if($category->status == 2) echo 'selected' ?>>غیرفعال</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="show_in_menu" class="form-label">نمایش در منو</label>
                                    <select class="form-select" name='show_in_menu' >
                                        <option value="1" <?php if($category->show_in_menu == 1) echo 'selected' ?>>فعال</option>
                                        <option value="2" <?php if($category->show_in_menu == 2) echo 'selected' ?>>غیرفعال</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">منوی والد</label>
                                    <select class="form-select" name='parent_id'>
                                    <option value="">منوی اصلی</option>
                                        <?php foreach ($parents as $parent) { 
                                            if($parent_id != $category->id){
                                            ?>
                                            <option value="<?= $parent->id ?>" <?php if ($category->parent_id == $parent->id) echo 'selected' ?>><?= $parent->name ?>
                                        </option>
                                        <?php }} ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="image" class="form-label">تصویر</label>
                                    <input class="form-control" type="file" id="image" name="image">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success">ثبت</button>
                                </div>
                            </form>

                        </section>
                    </section>
                </section>
            </section>



        </section>
    </section>






    <?php
    require_once BASE_PATH . '/template/admin/layouts/scripts.php';
    ?>


</body>

</html>