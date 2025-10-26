<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>ویرایش مقدار ویژگی محصول</title>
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
                                    ویرایش مقدار
                                </h5>

                            </div>
                            <div>
                                <a href="<?= url('admin/market/category-attribute-value/' . $attribute->id) ?>" class="btn btn-primary">بازکشت</a>
                            </div>
                        </section>
                        <section class="body-content">
                            <form class="row g-3" action="<?= url('admin/market/category-attribute-value/'.$attribute->id.'/update/' . $value->id) ?>" method="POST" enctype="multipart/form-data">
                                <div class="col-md-6">
                                    <label for="value" class="form-label">مقدار</label>
                                    <input type="text" class="form-control" id="value" name="value" value="<?= json_decode($value->value)->value ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="increase" class="form-label">افزایش قیمت</label>
                                    <input type="text" class="form-control" id="increase" name="increase" value="<?= json_decode($value->value)->increase ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">نوع</label>
                                    <select class="form-select" name='type'>
                                            <option value="0" <?php if ($value->type == 0) echo 'selected' ?>>تکی</option>
                                            <option value="1" <?php if ($value->type == 1) echo 'selected' ?>>چندگانه</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">محصول</label>
                                    <select class="form-select" name='product_id'>
                                        <?php foreach ($products as $product) { ?>
                                            <option value="<?= $product->id ?> " <?php if ($value->product_id == $product->id) echo 'selected' ?>><?= $product->name ?></option>
                                        <?php } ?>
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