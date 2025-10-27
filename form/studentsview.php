<?php

require_once '../includes/inc.php';
include_once "../includes/header.php";   
include_once  "../includes/nav.php";


if (isset($_POST['submit'])) {
    $id = $_POST['del_btn'];
    $sql = "DELETE from students where studentId = '$id'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>alert('تم الحذف')</script>";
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
    <strong>جدول</strong>الطلاب
   </div>
</div>

<div class="container">
 


         <div class="row">
            <a href="../form/addstudent.php"><button class="btn btn-info col-lg-3 col-md-4 col-sm-11 col-xs-11 button" 
            style="margin-left: 15px;margin-bottom: 5px"><span>
            </span> إضافه طالب</button></a>
         </div>
      </div>
      <table class="table table-bordered">
         <thead>
            <tr>
               <th>رقم الطالب</th>
               <th>اسم الطالب</th>
               <th>الايمل</th>
               <th>القسم</th>
               <th>رقم الموبايل</th>
               <th>حذف</th>
            </tr>
         </thead>
        
         <tbody>
     
      <?php 

		          $sql = "SELECT * FROM students";
		          $query = mysqli_query($conn, $sql);
		       
		          while ( $row = mysqli_fetch_assoc($query)) {        	
		           ?>
		          <tbody> 
		            <tr> 
		           
		             <td><?php echo $row['studentId']; ?></td>
		             <td><?php echo $row['name1']; ?></td>
		             <td><?php echo $row['email']; ?></td>
		             <td><?php echo $row['dept']; ?></td>
		             <td><?php echo $row['phoneNumber']; ?></td>
		             
		             <td>
		             	<form action="studentsview.php" method="post">
		             		<input type="hidden" value="<?php echo $row['studentId']; ?>" name="del_btn">
		             		<button name="submit" class="btn btn-danger">حذف</button>
		             	</form> 
		         	</td>
		            </tr> 
		           
		         </tbody> 
		         <?php } ?>
		   </table>		 

   </div>


</body>