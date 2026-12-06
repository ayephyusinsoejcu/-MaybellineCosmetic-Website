<?php 
session_start()
?>
<!DOCTYPE html>
<html>
<head>
  <title>Index</title>
   <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body
{
background-image:url("img/maybellinelg.jpg" );
 background-repeat: no-repeat;
  background-size: 100%;
  }
</style> 
  <link rel = "stylesheet" type = "text/css" href = "css/style.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <link rel="mask-icon" href="https://www.wix.com/favicon.ico"> 
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
  
<div id="header">
    <div id="logo"><img src="img/maybellinelogo.jpg"></div>
    <div id="companyTitle">Maybelline NewYork</div>
  </div>
  <div id="navigation">
  <div class="w3-dropdown-hover">
    <a href="home.php">Home</a>
	<a href="shop.php">Shop</a>
	<a href="aboutus.php">About Us</a>
	<a href="fqa.php">FAQ</a>
	<a href="contactus.php">Contact Us</a>
	<a href="logout.php">Logout</a>
</div>
  <div id="container">
    <div id = "subcontainer">
     <div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
    <ol class="carousel-indicators">
      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
      <li data-target="#myCarousel" data-slide-to="1"></li>
      <li data-target="#myCarousel" data-slide-to="2"></li>
    </ol>

    <!-- Wrapper for slides -->
    <div class="carousel-inner">
      <div class="item active">
        <img src="img/Maybelline.jpg" alt="logo1" style="width: 100%;
  height: 250px;">
      </div>

      <div class="item">
        <img src="img/newlogo.jpg" alt="logo2" style="width: 100%;
  height: 250px;" align="center;">
      </div>
    
      <div class="item">
        <img src="img/logo3.png" alt="logo3" style="width: 100%;
  height: 250px;">
      </div>
    </div>

    <!-- Left and right controls -->
    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>
   
</body>
 <div id = "footer">
    <br>
    <i class="fa fa-facebook-f" style="font-size:24px"></i>
    <i class="fa fa-twitter" style="font-size:24px"></i>
    <i class="fa fa-instagram" style="font-size:24px"></i>
    <br>Maybelline Myanmar Company ltd.<br>
		No.11-A, Inya Road, Kamaryut Township.
Yangon<br>
    ©2020 by Maybelline. Proudly created with Aye Phyu Sin Soe
  </div>
</html>