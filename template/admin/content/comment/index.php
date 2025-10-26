<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require_once BASE_PATH . '/template/admin/layouts/head-tag.php';
    ?>
    <title>نظرات</title>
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
                    require_once BASE_PATH . '/template/admin/layouts/partials/success.php'
                    ?>
                    <div class="alert alert-success d-none" id="alert">

                    </div>
                    <section class="main-body-container">
                        <section class="main-body-container-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5>
                                    نظرات
                                </h5>
                                <p>
                                    در این بخش لیست نظرات به شما ارائه داده می شود
                                </p>
                            </div>

                        </section>
                        <section class="body-content">

                            <table class="table">
                                <thead class="table-info">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">نظر</th>
                                        <th scope="col">نویسنده</th>
                                        <th scope="col">پست</th>
                                        <th scope="col">پاسخ</th>
                                        <th scope="col">وضعیت</th>
                                        <th scope="col" class="text-center">تنظیمات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($comments as $comment) { ?>
                                        <tr>
                                            <th><?= $comment->id ?></th>
                                            <td><?= $comment->body ?></td>
                                            <td><?= $comment->username ?></td>
                                            <td><?= $comment->product ?></td>
                                            <td><?= $comment->parent_id ? 'هست' : '-' ?></td>

                                            <td>
                                                <?php if($comment->status == 'unseen'){ ?>
                                                <span class="badge bg-primary align-center">دیده نشده</span>
                                                <?php }
                                                elseif($comment->status == 'seen'){ ?>
                                                <span class="badge bg-info">دیده شده</span>
                                                <?php }else{ ?>
                                                    <span class="badge bg-success">تایید شده</span>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center">
                                                    <div class="mx-2">
                                                        <a href="<?= url('admin/content/comment/change-status/' . $comment->id) ?>" class="btn btn-sm  bg-warning" >
                                                            <i class="fa fa-edit"> تغییر وضعیت</i>
                                                        </a>
                                                    
                                                    </div>
                                                    <div class="mx-2">
                                                        <a href="<?= url('admin/content/comment/show/' . $comment->id) ?>" class="btn btn-sm bg-secondary">
                                                            <i class="fa fa-eye"> نمایش</i>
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


</body>

</html>