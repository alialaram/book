<?php

require_once '../includes/inc.php';
include_once "../includes/header.php";   
include_once  "../includes/nav.php";


if(isset($_POST['submit'])){
   
  
    $name =mysqli_real_escape_string($conn,$_POST['name']);
    $email =mysqli_real_escape_string($conn,$_POST['email']);
    $dept =mysqli_real_escape_string($conn,$_POST['dept']);
    $phone =mysqli_real_escape_string($conn,$_POST['phoneNumber']);


    $sql = "INSERT INTO students(name1, email,dept, phoneNumber) 
    VALUES ( '$name', '$email','$dept','$phone') ";

    $query = mysqli_query($conn, $sql);
    $error = false;
    if($query){
     $error = true;
     echo "<script>alert('تمت اضافه الطالب بنجاح');
     location.href ='addstudent.php';
     </script>";
    }
    else{
      echo "<script>alert('حدث خطا حاول مره اخرى');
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
      <p style="text-align: center">إضافه طالب</p>
      <div class="container">

      <div class="panel-heading">
      <?php if(isset($error)===true) { ?>

         <div class="alert alert-danger alert-dismissible fade show" role="alert">
         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong>تمت الاضافة</strong>
         </div>
         <?php } ?>

         <form role="form"  action="addstudent.php" method="post">

            <div class="form-group">
               <label for="Title" class="col-sm-2 control-label">الاسم</label>
               <div class="col-sm-10">
                  <input type="text" class="form-control" name="name" placeholder="الاسم"  required>
               </div>
            </div>


            <div class="form-group col-lg-12 col-sm-8">
               <label for="Publisher" class="col-sm-2 control-label">الايميل</label>
               <div class="col-sm-10">
                  <input type="email" class="form-control" name="email" placeholder="الايميل"  required>
               </div>
            </div>
         

            <div class="form-group col-lg-8 col-sm-8">
               <label for="Publisher" class="col-sm-2 control-label">القسم</label>
               
              <select class="form-select form-select-md "  required name="dept">
              <option selected disabled>القسم</option>
              <option>قسم العلوم</option>
              <option>قسم البرمجة</option>
              <option>قسم التاريخ</option>
             </select>
            </div>

                            


            <div class="form-group col-lg-12 col-sm-8">
               <label for="Publisher" class="col-sm-2 control-label">الموبايل</label>
               <div class="col-sm-10">
                  <input type="number" class="form-control" name="phoneNumber" placeholder="االموبايل"  required>
               </div>
            </div>
            
            <br>
            <div class="form-group">
               <div class="col-sm-offset-2 col-sm-10">
                  <button  name="submit" class="btn btn-warning col-lg-12" data-toggle="modal">
                إضافه طالب
                  </button>
               </div>
             </div>

         </form>
      </div>
</div>
   </div>
</div>