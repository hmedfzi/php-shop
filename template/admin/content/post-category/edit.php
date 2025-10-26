<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>ویرایش دسته بندی پست </title>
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
                                    ویرایش دسته بندی پست ها
                                </h5>
                                
                            </div>
                            <div>
                                <a href="<?= url('admin/content/post-category') ?>" class="btn btn-primary">بازکشت</a>
                            </div>
                        </section>
                        <section class="body-content">
                            <form class="row g-3" action="<?= url('admin/content/post-category/update/' . $category->id) ?>" method="POST" enctype="multipart/form-data">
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
                                    <label for="image" class="form-label">تصویر</label>
                                    <input class="form-control" type="file" id="image" name="image">
                                    <img src="<?= asset($category->image) ?>" alt="" width="100" height="100" class="mt-2">
                                </div>
                                <div class="col-md-6">
                                    <label for="status" class="form-label">وضعیت</label>
                                    <select class="form-select" name='status' >
                                        <option value="1" <?php if($category->status == 1) echo 'selected' ?>>فعال</option>
                                        <option value="2" <?php if($category->status == 2) echo 'selected' ?>>غیرفعال</option>
                                    </select>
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