<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <div class="main-wrapper">
        <nav class="fixed-top">
            <header class="header d-flex justify-content-between py-1">

                <div class="right-header d-flex align-items-center gap-3">
                    <div class="logo d-none d-md-block">
                        <a href="/"> المشترك الشهري</a>
                    </div>

                    <div class="px-3">
                        <a href="#"><i class="fa-solid fa-chart-bar" id="sidebar-toggle"></i></a>
                    </div>
                    <form action="" class="d-none d-md-block">
                        <input type="text" class="form-control " placeholder="اكتب اسم المنتج للبحث ">
                    </form>
                </div>


                <div class="left-header d-flex align-items-center gap-3 px-3">
                    <div class="icons d-flex gap-3">
                        <a class="position-relative comment" href=""><i class="fa-regular fa-comment"></i></a>
                        <a class="position-relative envelop" href=""><i class="fa-solid fa-envelope"></i></a>
                        <a class="position-relative bell" href=""><i class="fa-regular fa-bell"></i></a>
                        <a "] href=""><i class=" fa-solid fa-user "></i></a>
                    </div>

                    <div class=" avatar">
                            <img src="assets/images/images2.jpeg" alt="">
                    </div>

                    <a href=""><i class="fa-solid fa-bars-staggered active-users"></i></a>

                </div>
            </header>


            <?php echo $__env->yieldContent('content'); ?>

            <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
            <script src="assets/js/charts.js"></script>
            <script src="assets/js/bootstrap.js"></script>
            <script src="assets/js/script.js"></script>
</body>

</html>
<?php /**PATH C:\Users\HP\Desktop\ملفات لارافيل\online_taiz_shop (1)\online_taiz_shop\resources\views/layouts/master.blade.php ENDPATH**/ ?>