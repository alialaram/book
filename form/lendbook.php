



<?php

require_once '../includes/inc.php';
include_once "../includes/header.php";   
include_once  "../includes/nav.php";


if(isset($_POST['submit'])){
   
  
    $studentId =mysqli_real_escape_string($conn,$_POST['studentID']);
    $bdate =mysqli_real_escape_string($conn,$_POST['borrowDate']);
    $due =mysqli_real_escape_string($conn,$_POST['dueDate']);
    $bookId =mysqli_real_escape_string($conn,$_POST['bookId']);
   
    $sql = "INSERT INTO borrow (studentId, bookId, borrowDate, returnDate)
     values('$studentId','$bookId', '$bdate', '$due')";
    $query = mysqli_query($conn, $sql);
   
if($query){
   
   		echo "
   			<script type = 'text/javascript'>
            
                  alert ('تمت الاضاف');
                  document.write ('بنجاح');
             
         </script>    ";
   			header("Location: borrowedbooks.php");
   
   
   	}
   	else {
   		echo "
   		<script>
   		alert('هناك خطا');
   		</script>
   	";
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
      <p style="text-align: center">إستعاره الكتب</p>
      <div class="container">


         <form role="form"  action="#" method="post">

            <div class="form-group">
               <label for="Title" class="col-sm-2 control-label">رقم الكتاب</label>
               <div class="col-sm-10">
                  <input type="text" class="form-control" name="bookId" placeholder="رقم الكتاب"  required value="<?php ?>">
               </div>
            </div>


            <div class="form-group col-lg-12 col-sm-8">
               <label for="Publisher" class="col-sm-2 control-label">رقم الطالب</label>
               <div class="col-sm-10">
                  <input type="text" class="form-control"  name="studentID" placeholder="رقم الطالب"  required value="<?php ?>">
               </div>
            </div>
         

                  <div class="form-group col-lg-12 col-sm-8">
               <label for="Publisher" class="col-sm-2 control-label">تاربخ الاستعاره</label>
               <div class="col-sm-10">
                  <input type="date" class="form-control" name="borrowDate" id="brand" placeholder="تاريخ الاستعاره"  required value="<?php ?>">
               </div>
            </div>             

             
                <div class="form-group col-lg-12 col-sm-8">
               <label for="Publisher" class="col-sm-2 control-label">تاربخ الارجاع</label>
               <div class="col-sm-10">
                  <input type="date" class="form-control"  name='dueDate' placeholder="تاريخ الارجاع"  required value="<?php ?>">
               </div>
            </div>

            <br>
            <div class="form-group">
               <div class="col-sm-offset-2 col-sm-10">
                  <button  name="submit" class="btn btn-info col-lg-12" data-toggle="modal">
                حفظ
                  </button>
               </div>
             </div>

         </form>
      </div>
</div>
   </div>
</div>


