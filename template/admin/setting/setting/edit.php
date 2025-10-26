<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>ویرایش تنظیمات</title>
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
                                    ویرایش تنظیمات
                                </h5>
            
                            </div>
                            <div>
                                <a href="<?= url('admin/setting/setting') ?>" class="btn btn-primary">بازکشت</a>
                            </div>
                        </section>
                        <section class="body-content">
                            <form class="row g-3" action="<?= url('admin/setting/setting/update/' . $setting->id) ?>" method="POST" enctype="multipart/form-data">
                                <div class="col-md-6">
                                    <label for="title" class="form-label">عنوان</label>
                                    <input type="text" class="form-control" name="title" value="<?= $setting->title ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="mobile" class="form-label">کلمات کلیدی</label>
                                    <input type="text" class="form-control" name="keywords" value="<?= $setting->keywords ?>">
                                </div>
            
                                <div class="col-md-12">
                                    <label for="email" class="form-label">توضیحات</label>
                                    <input type="text" class="form-control" name="description" value="<?= $setting->description ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="logo" class="form-label">لوگو</label>
                                    <input class="form-control" type="file" name="logo">
                                    <img src="<?= asset($setting->logo) ?>" alt="" width="200" height="100" class="my-2">
                                </div>
                                <div class="col-md-6">
                                    <label for="icon" class="form-label">آیکون</label>
                                    <input class="form-control" type="file"  name="icon">
                                    <img src="<?= asset($setting->icon) ?>" alt="" width="200" height="100" class="my-2">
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