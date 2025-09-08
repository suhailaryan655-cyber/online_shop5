<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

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
                        <a href="/"> صفحة المشترك الشهري</a>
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
                        <a class="position-relative envelope" href=""><i class="fa-solid fa-envelope"></i></a>



<!-- //ايقونة الرسائل -->
                        <div class="message-container position-relative "id="message-container">
                         <i class="fa-regular fa-comment"></i>
                         <ul class="messages-area position-absolute text-center " id="messages-area">
                            <div class="messages-header">
                                <h3 class="color:blue;">أحدث الرسائل</h3>
                            </div>



                           <li class="d-flex align-items-center justify-content-between">
                            <div class="d-flex gap-3 item-menu-left">
                                <img src="assets/images/person2.jpeg" alt="">
                                <h4>kkkkkk</h4>
                            </div>
                             <i class="fa-regular fa-comment"></i>
                           </li>
                           <a href="http://">كافة الرسائل</a>
                         </ul>
                        </div>











                        <a class="position-relative bell" href=""><i class="fa-regular fa-bell"></i></a>

                        <!-- <a  href=""><i class="fa-solid fa-user "></i></a> -->
                        <!-- أيقونة المستخدم مع قائمة تسجيل الدخول والخروج -->
                        <div class="dropdown">
                            <a class="dropdown-toggle text-dark" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-user"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end text-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                        data-bs-target="#loginModal">تسجيل الدخول</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="#">تسجيل الخروج</a></li>
                            </ul>
                        </div>

                    </div>

                    <div class="avatar">
                        <img src="assets/images/images2.jpeg" alt="">
                    </div>


                    <!-- <a href=""><i class="fa-solid fa-bars-staggered active-users"></i></a> -->

                </div>
            </header>
        </nav>

        <div class="sidebar" id="sidebar">
            <div class="profile">
                <img width="90" src="assets/images/images2.jpeg" alt="">
                <h3>kkkkk</h3>
            </div>

            <ul class="ul-sidebar">

                <li class="mb-2 active">
                    <i class="fa-solid fa-house-user fs-5"></i>
                    <a href="../dashboard/Main-content.blade.php" class="m-r-10">لوحة التحكم</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-right-to-bracket fs-5"></i>
                    <a href="{{ url('/login_reg') }}" class="m-r-10">تسجيل الدخول</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-user-pen fs-5"></i>
                    <a href="../dashboard/managment-account.blade.php" class="m-r-10">إدارة الحساب</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-user-plus fs-5"></i>
                    <a href="{{ url('/register') }}" class="m-r-10">إنشاء حساب مستخدم</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-id-card fs-5"></i>
                    <a href="{{ route('profile.index') }}"  class="m-r-10">البروفايل</a>
                </li>

                <li class="mb-2">
                    <i class="fa-solid fa-store fs-5"></i>
                    <a href="../dashboard/show-products.blade.php" class="m-r-10">تصفح المنتجات</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-store fs-5"></i>
                    <a href="" class="m-r-10">تصفح الاقسام</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-chart-simple fs-5"></i>
                    <a href="" class="m-r-10">سجل المنتجات الأكثر مبيعًا</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-box-open fs-5"></i>
                    <a href="" class="m-r-10">المنتجات الناقصة</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-basket-shopping fs-5"></i>
                    <a href="" class="m-r-10">سجل الطلبات</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-money-bill-trend-up fs-5"></i>
                    <a href="" class="m-r-10">سجل المبيعات</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-square-plus fs-5"></i>
                    <a href="EditCategorey.html" class="m-r-10">إضافة / تعديل المنتجات</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-list-check fs-5"></i>
                    <a href="" class="m-r-10">اختيار فئات المنتجات</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-sliders fs-5"></i>
                    <a href="EditCategorey.html" class="m-r-10">تعديل الفئات المختارة</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-chart-pie fs-5"></i>
                    <a href="Reports.html" class="m-r-10">التقارير الدورية</a>
                </li>
                <li class="mb-2">
                    <i class="fa-solid fa-arrow-right-from-bracket fs-5"></i>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
        <div class="content px-3" id="content">
            <div class="inner-content ">
                <div class="container-fluid">
                    <div class="row gap-2  flex-wrap flex-md-nowrap ">
                        <div class="col-md-3 stat stat-red flex-shrink-1">
                            <div>
                                <h3 class="mb-3">عدد المنتجات الخاصة بك</h3>
                                <h4>1500 منتج</h4>
                                <p class="text-white">يتم تحديث العدد بشكل يومي</p>
                            </div>

                            <div>
                                <i class="fa-solid fa-box-open fs-2"></i>
                            </div>
                        </div>
                        <div class="col-md-3 stat stat-green flex-shrink-1">
                            <div>
                                <h3 class="mb-3">عدد الطلبات على منتجاتك</h3>
                                <h4>1500 طلب</h4>
                                <p class="text-white">يتم تحديث العدد بشكل يومي</p>
                            </div>

                            <div>
                                <i class="fa-solid fa-cart-shopping fs-2"></i>
                            </div>
                        </div>
                        <div class="col-md-3 stat stat-blue flex-shrink-1">
                            <div>
                                <h3 class="mb-3">إجمالي مبيعاتك</h3>
                                <h4>1500 عملية</h4>
                                <p class="text-white">يتم تحديث العدد بشكل يومي</p>
                            </div>

                            <div>
                                <i class="fa-solid fa-money-check-dollar fs-2"></i>
                            </div>
                        </div>
                        <div class="col-md-3 stat stat-yellow flex-shrink-1">
                            <div>
                                <h3 class="mb-3">عدد التقارير الدورية</h3>
                                <h4>1500 تقرير</h4>
                                <p class="text-white">يتم تحديث العدد بشكل يومي</p>
                            </div>

                            <div>
                                <i class="fa-solid fa-chart-pie fs-2"></i>
                            </div>
                        </div>


                    </div>
                    <div class="row mt-5">
                        <div class="col-md-6 mb-3 p-r-0">
                            <div class="card">
                                <p class="text-center mt-2">جدول توضيحي لنسبة تسجيل المنتجات على مدار العام</p>
                                <div id="chart">

                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 p-l-1">
                            <div class="card">
                                <p class="text-center mt-2">جدول توضيحي لنسبة تسجيل المنتجات على مدار العام</p>
                                <div id="chart1">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="assets/js/charts.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/script.js"></script>
</body>

</html>
