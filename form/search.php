<!DOCTYPE html>
<html dir="rtl">

<head>

    <title>صفحه البحث</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet" type="text/css" media="screen">
</head>

<script type="text/javascript">
    $(function() {
        $("#search_file").focus();
    });

</script>


<div class="container">
    <div class="row">
        <div class="col-lg-12">

            <form method="post" action="">
                <br />
                <p style="font-size:18px; margin-left:100px;">بحث بالاسم
                    <input type="text" autofocus="autofocus" name="search_file" id="search_file" style="width:230px; font-size:18px;" class="textboxclass" />

                    <input type="submit" style="font-size:18px; margin-top:-9px;" class="btn btn-primary" name="submit" value="بحث">
                </p>

            </form>

            <a href="borrowedbooks.php"><input type="submit" style="font-size:16px; margin-top:10px;" class="btn btn-info" name="submit" value="الرجوع للصفحة الرئيسية"></a>
            <br>
            <br>
            <table class="table  table-hover table-responsive  table-primary">
                <thead class="table-warning">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">الكتاب</th>
                        <th scope="col">الناشر</th>
                        <th scope="col">القسم</th>
                        <th scope="col">دار النشر</th>

                    </tr>


                </thead>
                <tbody>
                    <?php
require_once '../includes/inc.php';

error_reporting(0);
if ($_POST['submit']) {
$search_file = $_POST['search_file'];

$sql=mysqli_query($conn,"select * from books where bookname like '%$search_file%'
 or author like '%$search_file%'  or categories like '%$search_file%' Order by bookname ASC");


			if (empty($search_file)) {
			echo '<script language="javascript">';
			echo 'alert("عليك بملئ الحقل الرجاء المحاوله مره اخرى")';
			echo '</script>';
			header( "refresh:2; url=index.php" ); 
			}
			else if (mysqli_num_rows($sql) > 0) 
			{            
			$i = 1;
			while ($row = mysqli_fetch_array($sql)) {
				?>
                    <tr>
                        <td><?php echo $row ['bookId'] ;?></td>
                        <td><?php echo $row ['bookname'] ;?></td>
                        <td><?php echo $row['author']; ?></td>
                        <td><?php echo $row['categories']; ?></td>
                        <td><?php echo $row['publisherName']; ?></td>

                    </tr>
                    <?php
			$i++;
			}
			} 
			else 
			{
			echo '<div class="alert alert-danger" style="width:130px; 
			float:left; margin-top:-142px;">لاتوجد نتائج</div>';
			}
			
			?>


                    <?php

}

?>



                </tbody>
            </table>

        </div>
    </div>
</div>

</html>
