<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>ویرایش کد تخفیف</title>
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
                                <a href="<?= url('admin/market/discount') ?>" class="btn btn-primary">بازکشت</a>
                            </div>
                        </section>
                        <section class="body-content">
                            <form class="row g-3" action="<?= url('admin/market/discount/update/' . $discount->id) ?>" method="POST">
                                <div class="col-md-6">
                                    <label for="" class="form-label">کد</label>
                                    <input type="text" class="form-control" name="code" value="<?= $discount->code ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="" class="form-label">مقدار</label>
                                    <input type="text" class="form-control" name="amount" value="<?= $discount->amount ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="status" class="form-label">نوع تخفیف</label>
                                    <select class="form-select" name='amount_type'>
                                        <option value="0" <?php if ($discount->amount_type == 0) echo 'selected' ?>>درصدی</option>
                                        <option value="1" <?php if ($discount->amount_type == 1) echo 'selected' ?>>ریالی</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="" class="form-label">سقف</label>
                                    <input type="text" class="form-control" name="discount_ceiling" value="<?= $discount->discount_ceiling ?>">
                                </div>
                                <div id="div1" class="col-md-12">
                                    <label for="type" class="form-label">نوع تخصیص</label>
                                    <select class="form-select" name='type' id="type">
                                        <option value="0" <?php if ($discount->type == 0) echo 'selected' ?>>عمومی</option>
                                        <option value="1" <?php if ($discount->type == 1) echo 'selected' ?>>خصوصی</option>
                                    </select>
                                </div>
                                <div id="div2" class="col-md-6" style="display:none">
                                    <label class="form-label">کاربر</label>
                                    <select class="form-select" name='user_id' id="user_id">
                                        <?php foreach ($users as $user) { ?>
                                            <option value="<?= $user->id ?>" <?php if ($discount->user_id == $user->id) echo 'selected' ?>><?= $user->email ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="start_date">شروع</label>
                                    <input type="text" class="form-control d-none" id="start_date" name="start_date"
                                        required autofocus>
                                    <input type="text" class="form-control" id="start_date_view" required autofocus value="<?= $discount->start_date ?>">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="end_date">پایان </label>
                                    <input type="text" class="form-control d-none" id="end_date" name="end_date"
                                        required autofocus>
                                    <input type="text" class="form-control" id="end_date_view" required autofocus value="<?= $discount->end_date ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="status" class="form-label">وضعیت</label>
                                    <select class="form-select" name='status'>
                                        <option value="0" <?php if ($discount->status == 0) echo 'selected' ?>>غیرفعال</option>
                                        <option value="1" <?php if ($discount->status == 1) echo 'selected' ?>>فعال</option>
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


    <script>
        const typeSelect = document.getElementById('type');
        const div1 = document.getElementById('div1');
        const div2 = document.getElementById('div2');
        const userSelect = document.getElementById('user_id'); // فرض: select دوم این id را دارد

        function toggleDivs() {
            if (typeSelect.value === '1') {
                div1.classList.remove('col-md-12');
                div1.classList.add('col-md-6');
                div2.style.display = 'block';
            } else {
                div1.classList.remove('col-md-6');
                div1.classList.add('col-md-12');
                div2.style.display = 'none';
                userSelect.value = ""; // مقدار user_id را خالی می‌کند
            }
        }

        // هنگام بارگذاری صفحه بررسی اولیه
        toggleDivs();

        // تنظیم رویداد تغییر مقدار select
        typeSelect.addEventListener('change', toggleDivs);
    </script>

</body>

</html>