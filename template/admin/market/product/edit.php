<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>ویرایش محصول</title>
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
                                    ویرایش محصول
                                </h5>

                            </div>
                            <div>
                                <a href="<?= url('admin/market/product') ?>" class="btn btn-primary">بازکشت</a>
                            </div>
                        </section>
                        <section class="body-content">
                            <form class="row g-3" id="form" action="<?= url('admin/market/product/update/' . $product->id) ?>" method="POST" enctype="multipart/form-data">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">نام</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?= $product->name ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="slug" class="form-label">نامک</label>
                                    <input type="text" class="form-control" id="slug" name="slug" value="<?= $product->slug ?>">
                                </div>
                                <div class="col-md-12">
                                    <label for="introduction" class="form-label">معرفی محصول</label>
                                    <textarea id="introduction" name="introduction"> <?= $product->introduction ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">دسته بندی</label>
                                    <select class="form-select" name='product_category_id'>
                                        <?php foreach ($categories as $category) { ?>
                                            <option value="<?= $category->id ?> " <?php if ($product->product_category_id == $category->id) echo 'selected' ?>><?= $category->name ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">برند</label>
                                    <select class="form-select" name='brand_id'>
                                        <?php foreach ($brands as $brand) { ?>
                                            <option value="<?= $brand->id ?> " <?php if ($product->brand_id == $brand->id) echo 'selected' ?>><?= $brand->persian_name ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-4 ">
                                    <label for="weight" class="form-label">وزن</label>
                                    <input type="text" class="form-control" id="weight" name="weight" value="<?= $product->weight ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="length" class="form-label">طول</label>
                                    <input type="text" class="form-control" id="length" name="length" value="<?= $product->length ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="height" class="form-label">ارتفاع</label>
                                    <input type="text" class="form-control" id="height" name="height" value="<?= $product->height ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="price" class="form-label">قیمت</label>
                                    <input type="text" class="form-control" id="price" name="price" value="<?= $product->price ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="status" class="form-label">وضعیت</label>
                                    <select class="form-select" name='status'>
                                        <option value="1" <?php if ($product->status == 1) echo 'selected' ?>>فعال</option>
                                        <option value="2" <?php if ($product->status == 2) echo 'selected' ?>>غیرفعال</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="image" class="form-label">تصویر</label>
                                    <input class="form-control" type="file" id="image" name="image">
                                    <img src="<?= asset($product->image) ?>" alt="" height = "100" width="100">
                                </div>
                                <div class="col-md-12">
                                    <label for="tags" class="form-label">تگ ها</label>
                                    <select class="form-control tags" id="select_tags" multiple="multiple"  ></select>
                                    <input type="hidden" id="tags" name="tags" value = "<?= $product->tags ?>"  >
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
    <script>
        $(document).ready(function() {
            var tags_input = $('#tags');
            var select_tags = $('#select_tags');
            var default_tags = tags_input.val();
            var default_data = null;

            if(tags_input.val() != null && tags_input.val().length > 0){
                default_data = default_tags.split(',')
            }

            select_tags.select2({
                placeholder : 'لطفا تگ های خود را وارد نمایید.',
                tags : true ,
                data : default_data
            })

            select_tags.children('option').attr('selected', true).trigger('change');

            $("#form").submit(function(event){
                if(select_tags.val() != null && select_tags.val().length > 0){
                    var selectedSource = select_tags.val().join(',');
                    tags_input.val(selectedSource)
                }
            })
        });
    </script>


</body>

</html>