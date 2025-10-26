<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>نمایش نظر</title>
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
                                <h2>
                                    نمایش نظر
                                </h2>

                            </div>
                            <div>
                                <a href="<?= url('admin/content/comment') ?>" class="btn btn-primary">بازکشت</a>
                            </div>
                        </section>
                        <section class="body-content">
                            <div class="my-2 card p-3 bg-light">
                                <div class="d-flex">
                                    <h5 class="mx-2">متن نظر : </h5>
                                    <h6>
                                        <?= $comment->body ?>
                                    </h6>
                                </div>
                                <div class="d-flex">
                                    <h5 class="mx-2">نویسنده : </h5>
                                    <h6>
                                        <?= $comment->username ?>
                                    </h6>
                                </div>
                                <div class="d-flex">
                                    <h5 class="mx-2">پست : </h5>
                                    <h6>
                                        <?= $comment->product ?>
                                    </h6>
                                </div>
                                <div class="d-flex">
                                    <h5 class="mx-2">وضعیت : </h5>
                                    <h6>
                                        <?= $comment->status == 'seen' ? 'دیده شده' : 'تایید شده' ?>
                                    </h6>
                                </div>
                            </div>
                            <form action="<?= url('admin/content/comment/reply/' . $comment->id) ?>" method="POST" >
                                <div class="card p-3">
                                <h5>پاسخ : </h5>
                                <div class="mb-3">
                                    <textarea class="form-control" name="reply" rows="5"></textarea>
                                </div>
                                <button class="btn btn-success my-2">ثبت پاسخ</button>
                                </div>
                            </form>
                            <?php if (count($replies) > 0) { ?>
                                <div class="card p-3 bg-light">
                                    <h5>پاسخ ها</h5>
                                    <?php foreach ($replies as $reply) { ?>
                                        <div class="d-flex my-2">
                                            <h5 class="mx-2">متن پاسخ : </h5>
                                            <h6>
                                                <?= $reply->body ?>
                                            </h6>
                                        </div>
                                        <div class="d-flex">
                                            <h5 class="mx-2">نویسنده : </h5>
                                            <h6>
                                                <?= $reply->username ?>
                                            </h6>
                                        </div>
                                        <hr>
                                    <?php } ?>
                                </div>
                            <?php } ?>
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