<?php
error_reporting(0);
   session_start(); 

include_once 'header.php';

?>

<center>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <h4 class="text-info"><?php echo $_SESSION['admin']; ?> مرحبـــــــــــــاً</h4>
    </div>
</center>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mt-5">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <img src="./logo1.png" width="50" height="40" class="d-inline-block align-top" alt="Bootstrap" loading="lazy">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent2" aria-controls="navbarSupportedContent2" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent2">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a role="button" class="nav-link active" aria-current="page" href="../form/index.php">الرئيسية</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../form/bookstable.php">بيانات الكتب</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../form/addbook.php">إضافه كتب</a>
                </li>


                <li class="nav-item">
                    <a class="nav-link" href="../form/addstudent.php">إضافه طالب</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../form/studentsview.php">عرض جدول الطلاب</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../form/endbook.php">استعاره الكتب</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../form/borrowedbooks.php">عرض الكتب المستعارة</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../form/adduser.php">إضافة المشرفين</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../form/users.php">جدول المشرفين</a>
                </li>


                <li class="nav-item">
                    <a class="nav-link" href="../form/logout.php">خروج</a>
                </li>
            </ul>

        </div>
    </div>
</nav>
