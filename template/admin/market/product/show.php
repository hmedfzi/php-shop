<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>محصولات</title>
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
                                    محصول
                                </h5>
                                <p>
                                    در این بخش اطلاعاتی در مورد محصول به شما داده می شود.
                                </p>
                            </div>
                            <div>
                                <a href="<?= url('admin/market/product') ?>" class="btn btn-primary">بازگشت</a>
                            </div>
                        </section>
                        <section class="body-content">


                            <div class="card product-card">
                                <img src="<?= htmlspecialchars(asset($product->image)) ?>" alt="<?= htmlspecialchars($product->name) ?>" class="product-image card-img-top">
                                <div class="card-body">
                                    <h3 class="card-title text-center mb-4"><?= htmlspecialchars($product->name) ?></h3>

                                    <!-- تب‌های بوت‌استرپ -->
                                    <ul class="nav nav-tabs justify-content-center mb-4" id="productTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc" type="button" role="tab" aria-controls="desc" aria-selected="true">
                                                معرفی
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button" role="tab" aria-controls="specs" aria-selected="false">
                                                مشخصات فنی
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats" type="button" role="tab" aria-controls="stats" aria-selected="false">
                                                آمار و وضعیت
                                            </button>
                                        </li>
                                    </ul>

                                    <!-- محتویات تب‌ها -->
                                    <div class="tab-content" id="productTabContent">
                                        <!-- تب معرفی -->
                                        <div class="tab-pane fade show active" id="desc" role="tabpanel" aria-labelledby="desc-tab">
                                            <p><?= $product->introduction ?></p>
                                        </div>

                                        <!-- تب مشخصات فنی -->
                                        <div class="tab-pane fade" id="specs" role="tabpanel" aria-labelledby="specs-tab">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item"><b>ابعاد:</b> طول: <?= $product->length ?> cm، عرض: <?= $product->height ?> cm، وزن: <?= $product->weight ?> g</li>
                                                <li class="list-group-item"><b>برند:</b> <?= $product->brand_id ?></li>
                                                <li class="list-group-item"><b>دسته‌بندی:</b> <?= $product->product_category_id ?></li>
                                                <li class="list-group-item"><b>تگ‌ها:</b> <?= $product->tags ?></li>
                                            </ul>
                                        </div>

                                        <!-- تب آمار و وضعیت -->
                                        <div class="tab-pane fade" id="stats" role="tabpanel" aria-labelledby="stats-tab">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item"><b>قیمت:</b> <?= number_format($product->price) ?> تومان</li>
                                                <li class="list-group-item"><b>تعداد فروش:</b> <?= $product->sold_number ?></li>
                                                <li class="list-group-item"><b>بازدید:</b> <?= $product->view ?></li>
                                                <li class="list-group-item">
                                                    <b>وضعیت:</b>
                                                    <span class="badge bg-<?= $product->status == 1 ? 'success' : 'danger' ?>">
                                                        <?= $product->status == 1 ? 'فعال' : 'غیرفعال' ?>
                                                    </span>
                                                </li>
                                                <li class="list-group-item"><b>شناسه محصول:</b> #<?= $product->id ?></li>
                                                <li class="list-group-item"><b>تعداد قابل فروش:</b> <?= $product->marketable_number ?></li>
                                                <li class="list-group-item"><b>تاریخ ثبت:</b> <?= jDate($product->created_at) ?></li>
                                                <li class="list-group-item"><b>آخرین بروزرسانی:</b> <?= $product->updated_at ?></li>
                                            </ul>
                                        </div>
                                    </div>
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

    <script>
        const statusBtns = document.querySelectorAll(".status");

        statusBtns.forEach((statusBtn) => {
            statusBtn.addEventListener("change", (e) => {
                let targetBtn = e.target;
                let id = targetBtn.dataset.id;
                console.log(e.taget);

                fetch(
                        `http://localhost/myshop/admin/market/product-category/change-status/${id}`
                    )
                    .then((response) => response.json())
                    .then((result) => {
                        if (result.status == "ok") {
                            const alert = document.getElementById("alert");
                            alert.classList.remove("d-none");
                            alert.innerHTML = result.message;
                        }
                    });
            });
        });
    </script>

</body>

</html>