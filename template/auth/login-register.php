<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= asset('public/auth/assets/css/bootstrap/bootstrap-reboot.rtl.min.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/css/bootstrap/bootstrap.rtl.min.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/fontawesome/css/all.min.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/plugins/owlcarousel/assets/owl.carousel.min.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/plugins/owlcarousel/assets/owl.theme.default.min.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/css/style.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/css/cart.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/css/address.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/css/payment.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/css/filter.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/css/product.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/css/profile.css')?>">
    <link rel="stylesheet" href="<?= asset('public/auth/assets/css/login.css')?>">
    <title>ورود / ثبت نام</title>
</head>
<body>


    <form action="<?= url('login-register-store') ?>" method="POST">
        <section class="vh-100 d-flex justify-content-center align-items-center pb-5">
        <section class="login-wrapper mb-5">
            <section class="login-logo">
                <img src="assets/images/logo/4.png" alt="">
            </section>
            <section class="login-title">ورود / ثبت نام</section>
            <?php 
                $message = flash('login-error');
                if(!empty($message)){
            ?>
                <small class="text-danger"><?= $message ?></small>
            <?php } ?>
            <section class="login-info">شماره موبایل خود را وارد کنید</section>
            <section class="login-input-text">
                <input type="text" name="mobile">
            </section>
            <section class="login-btn d-grid g-2"><button class="btn btn-danger">ورود</button></section>
            <section class="login-terms-and-conditions"><a>شرایط و قوانین</a> را خوانده ام و پذیرفته ام</section>
        </section>
    </section>
    </form>


    
    <script src="<?= asset('public/auth/assets/js/jQuery-3.5.1.min.js')?>" ></script>
    <script src="<?= asset('public/auth/assets/js/popper.js')?>" ></script>
    <script src="<?= asset('public/auth/assets/js/bootstrap/bootstrap.min.js')?>" ></script>
    <script src="<?= asset('public/auth/assets/js/bootstrap/bootstrap.bundle.min.js')?>" ></script>
    <script src="<?= asset('public/auth/assets/plugins/owlcarousel/owl.carousel.min.js')?>"></script>
    <script src="<?= asset('public/auth/assets/js/main.js')?>" ></script>
</body>
</html>