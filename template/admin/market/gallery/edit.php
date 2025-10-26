<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>ویرایش برند</title>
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
                                    ویرایش برند
                                </h5>

                            </div>
                            <div>
                                <a href="<?= url('admin/market/brand') ?>" class="btn btn-primary">بازکشت</a>
                            </div>
                        </section>
                        <section class="body-content">
                            <form class="row g-3" action="<?= url('admin/market/brand/update/' . $brand->id) ?>" method="POST" enctype="multipart/form-data">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">نام فارسی</label>
                                    <input type="text" class="form-control" id="name" name="persian_name" value="<?= $brand->persian_name ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="english_name" class="form-label">نام انگلیسی</label>
                                    <input type="text" class="form-control" id="english_name" name="english_name" value="<?= $brand->english_name ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="slug" class="form-label">نامک</label>
                                    <input type="text" class="form-control" id="slug" name="slug" value="<?= $brand->slug ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="status" class="form-label">وضعیت</label>
                                    <select class="form-select" name='status'>
                                        <option value="1" <?php if ($brand->status == 1) echo 'selected' ?>>فعال</option>
                                        <option value="2" <?php if ($brand->status == 2) echo 'selected' ?>>غیرفعال</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="logo" class="form-label">تصویر</label>
                                    <input class="form-control" type="file" id="logo" name="logo">
                                    <img src="<?= asset($brand->logo) ?>" alt="" width = "100" height = "100">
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