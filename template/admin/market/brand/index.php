<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>برندها</title>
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
                                    برندها
                                </h5>
                                <p>
                                    در این بخش اطلاعاتی در مورد برندها به شما داده می شود
                                </p>
                            </div>
                            <div>
                                <a href="<?= url('admin/market/brand/create') ?>" class="btn btn-success">ساخت</a>
                            </div>
                        </section>
                        <section class="body-content">

                            <table class="table ">
                                <thead class="table-secondary">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">نام فارسی</th>
                                        <th scope="col">نام انگلیسی</th>
                                        <th scope="col">تصویر</th>                                        
                                        <th scope="col">تنظیمات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($brands as $brand) { ?>
                                        <tr>
                                            <th scope="row"><?= $brand->id ?></th>
                                            <td><?= $brand->persian_name ?></td>
                                            <td><?= $brand->english_name ?></td>
                                            <td><img src="<?= asset($brand->logo) ?>" alt="" width="200" height="100"></td>
                                            <td>
                                                <div class="d-flex">
                                                    <div class="mx-2">
                                                        <a href="<?= url('admin/market/brand/delete/' . $brand->id) ?>" class="text-danger">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    </div>
                                                    <div class="mx-2">
                                                        <a href="<?= url('admin/market/brand/edit/' . $brand->id) ?>" class="text-info">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>

                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>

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