<!DOCTYPE html>
<html>
<head>
  <title>Index</title>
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
    <a href="home.php">Home</a>
	<a href="Shop.php">Shop</a>
	<a href="Aboutus.php">About Us</a>
	<a href="FAQ.php">FAQ</a>
	<a href="Contactus.php">Contact Us</a>
	<a href="logout.php">Logout</a>
</div>
  <div id="container">
  <div id = "subcontainer">
  <div id="subcontainerforproduct">
<?php 
include 'DBConnection.php';
session_start();
$customer_name="unknown";
$cart= $_SESSION['cart'];
echo "<table border=1>";
echo"<tr><td>pid</td><td>pname</td><td>category</td><td>quantity</td><td>price</td><td>Image</td><td>Buy</td></tr>";
$grand_total=0;
$amount=0;
foreach ($cart as $key=>$qty){
    $sql="select * from product_tb where pid=$key";
    $result= $db->query($sql);
    $resultSet= $result->fetch();
    $amount=$qty*$resultSet['Price'];
    echo "<tr>";
    echo "<td>".$resultSet['PID']."</td>";
    echo "<td>".$resultSet['PName']."</td>";
    echo "<td>".$resultSet['Category']."</td>";
    echo "<td>".$qty."</td>";
    echo "<td>".$resultSet['Price']."</td>";
    echo "<td><img src= 'img/". $resultSet['Image']."' width='80px' height='50px'></td>";
    echo "<td>".$amount."</td>";
    echo "</tr>";
    $grand_total=$grand_total+$amount;
}
echo "<tr>";
echo "<td colspan='6'>Total Amount is</td>";
echo "<td> $grand_total</td>";
echo "</tr>";
echo "</table>";
$sqlInsert="Insert Into order_tb(Order_date,CID) value(now(),1)";
$db->exec($sqlInsert);
$OID=$db->lastInsertID();
$OID+=1;
$sqlInsert2="Insert Into order_detail_tb values(?,?,?,?)";
$stmt=$db-> prepare($sqlInsert2);
foreach ($cart as $key => $qty){
$stmt-> bindValue(1, $OID);
$stmt-> bindValue(2, $key);
$stmt-> bindValue(3, $amount);
$stmt-> bindValue(4, $qty);
$stmt-> execute();
}
session_destroy();
?>
			
		
				
			</form>
		</div>	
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