<?php

 session_start(); 
   
   if ((isset($_SESSION['add']) && $_SESSION['add'] === true)) {
   	header("Location:form/admin.php");
   	exit();
   }
   
   	if (isset($_GET['access'])) {
   		$alert_user = true;
   	}
   
require_once 'includes/inc.php';

   
   
   
   echo"<br>";
   
   if(isset($_POST['submit'])){
    $username =mysqli_real_escape_string($conn,$_POST['username']);
    $password =mysqli_real_escape_string($conn,$_POST['password']);
   
   	$sql= "SELECT * from admin where username = '$username' and  password =  '" . md5($password) . "' ";
   	$query = mysqli_query($conn, $sql);

   	if(mysqli_num_rows($query) > 0)
   	{
   			
   				while($row = mysqli_fetch_assoc($query)){
   					$_SESSION['add'] = true;
   					$_SESSION['admin'] = $row['username'];		
   					}
   					if ($_SESSION['add'] === true) {
   				header("Location:form/admin.php");
   				exit();
   					}
   	}
   		
   			else {
   						echo"<div class='alert alert-success alert-dismissable'>
   					
   						<strong style='text-align: center'> خطا بالاسم اوكلمه المرور</strong>  </div>";
   					}		
   					
   						
   
   		
   			}
   					



?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
   
    <title>دخول</title>
</head>

<div class="container">
<div class="mb-6 g-3 row justify-content-center">
<div class="col-lg-8">
      <p style="text-align: center">إضافة مشرف</p>
      <div class="container">
         <form role="form" enctype="multipart/form-data" action="index.php" method="post">

            <div class="form-group">
               <label for="Title" class="col-sm-2 control-label">اسم المشرف</label>
               <div class="col-sm-10">
                  <input type="text" class="form-control" name="username" placeholder="اسم المشرف"  required>
               </div>
            </div>


            <div class="form-group col-lg-12 col-sm-8">
               <label for="Author" class="col-sm-2 control-label">كلمه المرور</label>
               <div class="col-sm-10">
                  <input type="password" class="form-control" name="password" id="password" placeholder="كلمه المرور"  required>
               </div>
            </div>


               <div class="form-group">
               <div class="col-sm-offset-2 col-sm-10">
                  <button  name="submit" class="btn btn-info col-lg-12" data-toggle="modal">
            دخول
                  </button>
               </div>
             </div>
        
            
            <br>
          

         </form>
      </div>
</div>
   </div>

