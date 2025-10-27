<?php

require_once '../includes/inc.php';
include_once "../includes/header.php";   
include_once  "../includes/nav.php";


if(isset($_POST['submit'])){
   
    $title =mysqli_real_escape_string($conn,$_POST['title']);
    $author =mysqli_real_escape_string($conn,$_POST['author']);
    $publisher =mysqli_real_escape_string($conn,$_POST['publisher']);
    $category =mysqli_real_escape_string($conn,$_POST['category']);

$sql = "INSERT INTO books(bookname, author,  publisherName, categories)
        values ('$title','$author','$publisher','$category')";

    $query = mysqli_query($conn, $sql);

    if($query){
        echo "<script>alert('تمت اضافه معلومات الكتاب ');
                 location.href ='bookstable.php';
                 </script>";
    }
    else {
        echo "<script>alert('حدث خطا');
                 </script>"; 
    }
}

?>

<style>
.container{
    direction: rtl;
}
</style>

<div class="container">
<div class="mb-6 g-3 row justify-content-center">
<div class="col-lg-8">
      <p style="text-align: center">إضافة الكتب</p>
      <div class="container">
         <form role="form" enctype="multipart/form-data" action="addbook.php" method="post">

            <div class="form-group">
               <label for="Title" class="col-sm-2 control-label">اسم الكتاب</label>
               <div class="col-sm-10">
                  <input type="text" class="form-control" name="title" placeholder="اسم الكتاب"  required>
               </div>
            </div>


            <div class="form-group col-lg-12 col-sm-8">
               <label for="Author" class="col-sm-2 control-label">المولف</label>
               <div class="col-sm-10">
                  <input type="text" class="form-control" name="author" placeholder="اسم المؤلف"  required>
               </div>
            </div>

            <div class="form-group col-lg-12 col-sm-8">
               <label for="Publisher" class="col-sm-2 control-label">الناشر</label>
               <div class="col-sm-10">
                  <input type="text" class="form-control" name="publisher" placeholder="اسم الناشر"  required>
               </div>
            </div>

            <div class="form-group col-lg-8 col-sm-8">
               <label for="Publisher" class="col-sm-2 control-label">الفئه</label>
               
              <select class="form-select form-select-lg  " name="category">
              <option selected disabled>الكتب</option>
              <option>كتاب إسلامي</option>
              <option>كتاب برمجي</option>
              <option>كتاب تاريخي</option>
             </select>
            </div>
            
            <br>
            <div class="form-group">
               <div class="col-sm-offset-2 col-sm-10">
                  <button  name="submit" class="btn btn-info col-lg-12" data-toggle="modal">
                إضافه كتاب
                  </button>
               </div>
             </div>

         </form>
      </div>
</div>
   </div>
</div>