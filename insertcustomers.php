<!DOCTYPE html>
<html>
<head>
  <title>Insert Product</title>
  <link rel = "stylesheet" type = "text/css" href = "css/style.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <link rel="mask-icon" href="https://www.wix.com/favicon.ico"> 
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body>
  
<div id="header">
<style>
    body
{
background-image:url("img/maybellinelg.jpg" );
 background-repeat: no-repeat;
  background-size: 100%;
  }
</style> 
    <div id="logo"><img src="img/maybellinelogo.jpg"></div>
    <div id="companyTitle">Maybelline NewYork</div>
  </div>
  <div id="navigation">
  <div class="w3-dropdown-hover">
    <button class="w3-button" id="nav">Product</button>
    <div class="w3-dropdown-content w3-bar-block w3-border" id="na">
        <a href="viewproducts.php" class="w3-bar-item w3-button">View All Products</a>
        <a href="insertproducts.php" class="w3-bar-item w3-button">Insert</a>
        <a href="searchproducts.php" class="w3-bar-item w3-button">Update</a>
        <a href="deleteproducts.php" class="w3-bar-item w3-button">Delete</a>
      </div>
  </div>

  <div class="w3-dropdown-hover">
    <button class="w3-button" id="nav">Order</button>
    <div class="w3-dropdown-content w3-bar-block w3-border" id="na">
        <a href="vieworders.php" class="w3-bar-item w3-button">View All Order</a>
        <a href="insertorders.php" class="w3-bar-item w3-button">Insert</a>
        <a href="searchorders.php" class="w3-bar-item w3-button">Update</a>
        <a href="deleteorders.php" class="w3-bar-item w3-button">Delete</a>
      </div>
  </div>

  <div class="w3-dropdown-hover">
    <button class="w3-button" id="nav">Customer</button>
    <div class="w3-dropdown-content w3-bar-block w3-border" id="na">
        <a href="viewcustomers.php" class="w3-bar-item w3-button">View All User</a>
        <a href="insertcustomers.php" class="w3-bar-item w3-button">Insert</a>
        <a href="searchcustomers.php" class="w3-bar-item w3-button">Update</a>
        <a href="deletecustomers.php" class="w3-bar-item w3-button">Delete</a>
      </div>
  </div>
  <div class="w3-dropdown-hover">
    <button class="w3-button" id="nav">Exit</button>
    <div class="w3-dropdown-content w3-bar-block w3-border" id="na">
        <a href="logout.php" class="w3-bar-item w3-button">Logout</a>
    </div>
  </div>
  </div>
 
  <div id="container">
   <div id = "container">
		<div id = "subcontainerforproduct">
			<form action="" method="post">
			Enter customer name:
			<input type="text" name="cname" size="20"><br>
			Enter address:
			<input type="text" name="add" size="20"><br>
			Enter email:
			<input type="text" name="email" size="20"><br>
			Enter phone number:
			<input type="text" name="phno" size="20"><br>
			Enter password:
			<input type="text" name="psw" size="20"><br>
			
			<input type="submit" name="Insert" value="Insert">
			<input type="reset" name="Cancel" value="Cancel">
			</form>
	</div>
</body>
<div id = "footer">
    <<br>
    <i class="fa fa-facebook-f" style="font-size:24px"></i>
    <i class="fa fa-twitter" style="font-size:24px"></i>
    <i class="fa fa-instagram" style="font-size:24px"></i>
    <br>Maybelline Myanmar Company ltd.<br>
		No.11-A, Inya Road, Kamaryut Township.
Yangon<br>
    ©2020 by Maybelline. Proudly created with Aye Phyu Sin Soe
  </div>
</html>
<?php 
if(isset($_POST["Insert"])){
    $cn=$_POST["cname"];
    $add=$_POST["add"];
    $email=$_POST["email"];
    $phno=$_POST["phno"];
    $psw=$_POST["psw"];
    include 'DBConnection.php';
        //  $sql ="Insert Into tableName(col1,col2) Values($var1,$var2)";
        $sql="Insert Into customer_tb(CName,Address,Email,Phone,Password) Values('$cn','$add','$email','$phno','$psw')";
        echo $sql;
        $db -> exec($sql);
        echo "<script type='text/javascript'>alert('Insert data successful'); </script>";
        header("location: viewcustomers.php");
}
?>

