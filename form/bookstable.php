<?php

require_once '../includes/inc.php';
include_once "../includes/header.php";   
include_once  "../includes/nav.php";


if(isset($_POST['del'])){
   
    $id =$_POST['id'];

    $del = "DELETE from books where bookId = $id"; 
    $error = false;
    $result = mysqli_query($conn,$del);
            if ($result)
            {
            $error = true; 
            }			

 }




?>

<style>
table{
    direction: rtl;
}
</style>
<div class="container">

   <div class="alert alert-warning col-lg-7 col-md-12 col-sm-12 col-xs-12 
   col-lg-offset-2 col-md-offset-0 col-sm-offset-1 col-xs-offset-0" style="margin-top:70px">
    <strong>مكتبه</strong>الكتب
   </div>
</div>

<div class="container">
   <div class="panel panel-default">

      <div class="panel-heading">
      <?php if(isset($error)===true) { ?>

         <div class="alert alert-danger alert-dismissible fade show" role="alert">
         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong>تم الحذف</strong>
         </div>
         <?php } ?>

         <div class="row">
            <a href="../form/addbook.php"><button class="btn btn-success col-lg-3 col-md-4 col-sm-11 col-xs-11 button" 
            style="margin-left: 15px;margin-bottom: 5px">

            </span> إضافه كتاب</button></a>
         </div>
      </div>
      <table class="table table-bordered">
         <thead>
            <tr>
               <th>رقم الكتاب</th>
               <th>اسم الكتاب</th>
               <th>المؤلف</th>
               <th>الناشر</th>
               <th>الفئات</th>
               <th>حذف</th>
            </tr>
         </thead>
        
         <tbody>
     
         <?php 
            $sql = "SELECT * from books";
            
            $query = mysqli_query($conn, $sql); 
            $counter = 1;
            while ($row = mysqli_fetch_array($query)) { ?>
         <tbody>
            <td><?php echo $row['bookId']; ?></td>
            <td><?php echo $row['bookname']; ?></td>
            <td><?php echo $row['author']; ?></td>
            <td><?php echo $row['publisherName']; ?></td>
            <td><?php echo $row['categories']; ?></td>


            <form method='post' action='bookstable.php'>
               <input type='hidden' value="<?php echo $row['bookId']  ;?>" name='id'>
               <td><button name='del' type='submit' value='مسح' class='btn btn-danger'>مسح</button></td>
            </form>
         </tbody>
         <?php 	}
            ?>
      </table>
   </div>


</body>