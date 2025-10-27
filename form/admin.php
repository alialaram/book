<?php
   session_start(); 

   if (!(isset($_SESSION['add']) && $_SESSION['add'] === true)) {
   	header("Location: ../index.php");
   	exit();
   }
   else {
    	$admin = $_SESSION['admin'];
   }
require_once '../includes/inc.php';
include_once "../includes/header.php";   
include_once  "../includes/nav.php";
   
   ?>
<style>
    .btn1{
        margin-top: 70px;
        margin-left:70px;
        direction: rtl
    }


</style>

        <div class="btn1">
        <a href="studentsview.php">
        <button type="button" 
        class="btn btn-lg btn-outline-primary col-lg-3 col-md-4 col-sm-11 col-xs-11 button">
        بيانات الطلاب</button></a>
            
         <a href="bookstable.php">  
        <button type="button"
         class="btn btn-lg btn-outline-success col-lg-3 col-md-4 col-sm-11 col-xs-11 button">بيانات الكتب
      </button></a> 
            
           <a href="borrowedbooks.php">
        <button type="button"
         class="btn btn-lg btn-outline-warning col-lg-3 col-md-4 col-sm-11 col-xs-11 button">بيانات استعارة الكتب
      </button></a> 
            
  
        </div>