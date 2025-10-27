<?php

require_once '../includes/inc.php';
include_once "../includes/header.php";   
include_once  "../includes/nav.php";




?>

<style>
    table {
        direction: rtl;
    }

</style>
<div class="container">

    <div class="alert alert-warning col-lg-7 col-md-12 col-sm-12 col-xs-12 
   col-lg-offset-2 col-md-offset-0 col-sm-offset-1 col-xs-offset-0" style="margin-top:70px">
        <strong>إستعاره</strong>الكتب
    </div>
</div>

<div class="container">

    <div class="row">
        <a href="../form/search.php"><button class="btn btn-danger col-lg-3 col-md-4 col-sm-11 col-xs-11 button" style="margin-left: 15px;margin-bottom: 5px"><span>
                </span> بحث</button></a>
    </div>

    <div class="row">
        <a href="../form/endbook.php"><button class="btn btn-info col-lg-3 col-md-4 col-sm-11 col-xs-11 button" style="margin-left: 15px;margin-bottom: 5px"><span>
                </span> الكتب</button></a>
    </div>
</div>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>رقم الكتاب</th>
            <th>اسم الكتاب</th>
            <th>تاريخ الاقتراض</th>
            <th>تاريخ الارجاع</th>
            <th>رقم الطالب</th>
            <th>تعديل</th>
        </tr>
    </thead>

    <tbody>
        <?php
           
            $sql = "SELECT * FROM books NATURAL JOIN borrow;"; 	
            
            $query = mysqli_query($conn, $sql);
            $counter =1;
            	while($row = mysqli_fetch_array($query)){
            		
            		?>
    <tbody>
        <tr>
            <td><?php echo $counter++; ?></td>
            <td><?php echo $row['bookId'];?></td>
            <td><?php echo $row['bookname'];?></td>
            <td><?php echo $row['borrowDate']; ?></td>
            <td><?php echo $row['returnDate']; ?></td>
            <td><?php echo $row['studentId']; ?></td>
            <td>
                <a href="delete_query.php?bookId=<?php echo $row['bookId']?>"> <button class="btn btn-danger" data-toggle="modal">حذف</button></a>
            </td>

        </tr>
    </tbody>
    <?php }
            ?>
</table>

</div>


</body>
