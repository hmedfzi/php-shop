<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>گالری</title>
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

            <section class="row">
                <section class="col-12">
                    <?php
                    require_once BASE_PATH . '/template/admin/layouts/partials/success.php';
                    ?>
                    <div class="alert alert-success d-none" id="alert">

                    </div>
                    <section class="main-body-container">
                        <section class="main-body-container-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5>
                                    گالری
                                </h5>
                                <p>
                                    در این بخش اطلاعاتی در مورد گالری به شما داده می شود
                                </p>
                            </div>
                            <div class="d-flex justify-content">
                                <div class="mx-2">
                                <a href="<?= url('admin/market/'.$product->id.'/gallery/create') ?>" class="btn btn-success">ساخت</a>
                                </div>
                            <div class="mx-2">
                                <a href="<?= url('admin/market/product') ?>" class="btn btn-primary">بازگشت</a>
                            </div>
                            </div>
                        </section>
                        <section class="gallerybody">

                            <div class="container py-4">
                                <h2 class="gallery-title-001"><?= 'گالری تصاویر محصول ' . $product->name ?></h2>

                                <div class="container py-4">
                                    <div class="row">
                                        <?php foreach ($galleries as $gallery) { ?>
                                            <div class="col-md-4 col-sm-6 mb-4">
                                                <div class="card gallery-item-001 d-flex">
                                                    <img src="<?= asset($gallery->url) ?>" class="card-img-top" height="200px">
                                                    <div class="card-body text-center">
                                                        <h5 class="card-title"></h5>
                                                        <div class="d-flex justify-content-center gap-2 mt-3">
                                                            <a class="btn btn-danger" href="<?= url('admin/market/gallery/delete/' . $gallery->id) ?>">
                                                               <i class="fa fa-trash"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>

                        </section>
                    </section>
                </section>
            </section>



        </section>
    </section>






    <?php
    require_once BASE_PATH . '/template/admin/layouts/scripts.php';

    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



</body>

</html>