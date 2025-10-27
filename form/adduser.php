<?php

require_once '../includes/inc.php';
include_once "../includes/header.php";   
include_once  "../includes/nav.php";


if(isset($_POST['submit'])){
   
    $username =mysqli_real_escape_string($conn,$_POST['username']);
    $password1 =mysqli_real_escape_string($conn,$_POST['password1']);
    $password2 =mysqli_real_escape_string($conn,$_POST['password2']);
    $email =mysqli_real_escape_string($conn,$_POST['email']);

    
    if ($password1 == $password2) {
 	$sql = "INSERT into admin (username, password, email) values ( '$username',
   '" . md5($password1) . "','$email')";
   	 

    $query = mysqli_query($conn, $sql);

    	if ($query) {
   	$error = true;
   	}
   	else {
   	echo "<script>alert('خطا');
   				</script>";	
   	}
   
}
   
   	else {
   		echo  "<script>alert('كلمه السر غير متطابقة')</script>";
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
      <p style="text-align: center">إضافة مشرف</p>
      <div class="container">
          
           <?php if(isset($error)) { ?>
      
         <div class="alert alert-info alert-dismissible fade show" role="alert">
         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong>تمت الاضافة</strong>
         </div>
         <?php } ?>
          
         <form role="form" enctype="multipart/form-data" action="adduser.php" method="post">

            <div class="form-group">
               <label for="Title" class="col-sm-2 control-label">اسم المشرف</label>
               <div class="col-sm-10">
                  <input type="text" class="form-control" name="username" placeholder="اسم المشرف"  required>
               </div>
            </div>


            <div class="form-group col-lg-12 col-sm-8">
               <label for="Author" class="col-sm-2 control-label">كلمه المرور</label>
               <div class="col-sm-10">
                  <input type="password" class="form-control" name="password1" placeholder="كلمه المرور"  required>
               </div>
            </div>

            <div class="form-group col-lg-12 col-sm-8">
               <label for="Publisher" class="col-sm-2 control-label">إعاده كلمه المرور</label>
               <div class="col-sm-10">
                  <input type="password" class="form-control" name="password2" placeholder="إعاده كلمه المرور"  required>
               </div>
            </div>
             
                <div class="form-group col-lg-12 col-sm-8">
               <label for="Publisher" class="col-sm-2 control-label">الايميل</label>
               <div class="col-sm-10">
                  <input type="email" class="form-control" name="email" placeholder="الايميل"  required>
               </div>
            </div>

        
            
            <br>
            <div class="form-group">
               <div class="col-sm-offset-2 col-sm-10">
                  <button  name="submit" class="btn btn-info col-lg-12" data-toggle="modal">
                إضافه مشرف
                  </button>
               </div>
             </div>

         </form>
      </div>
</div>
   </div>
</div>