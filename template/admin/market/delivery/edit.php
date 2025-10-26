<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>ویرایش روش ارسال</title>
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
                                    ویرایش روش ارسال
                                </h5>

                            </div>
                            <div>
                                <a href="<?= url('admin/market/delivery') ?>" class="btn btn-primary">بازکشت</a>
                            </div>
                        </section>
                        <section class="body-content">
                            <form class="row g-3" action="<?= url('admin/market/delivery/update/' . $delivery->id) ?>" method="POST" >
                                <div class="col-md-6">
                                    <label for="" class="form-label">نام</label>
                                    <input type="text" class="form-control" name="name" value="<?= $delivery->name ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="" class="form-label">مبلغ</label>
                                    <input type="text" class="form-control" name="amount" value="<?= $delivery->amount ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="" class="form-label">زمان</label>
                                    <input type="text" class="form-control" name="time" value="<?= $delivery->time ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="" class="form-label">واحد</label>
                                    <input type="text" class="form-control" name="unit" value="<?= $delivery->unit ?>">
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