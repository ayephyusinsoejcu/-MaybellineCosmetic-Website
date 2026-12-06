<?php 
include 'DBConnection.php';
$sql="Select * from product_tb";
$stmt=$db->query($sql);
$resultSet=$stmt->fetchAll();
session_start();

if($_SERVER['REQUEST_METHOD']=="POST"){
    $flag=false;
    $id=$_POST['pid'];
    foreach ($_SESSION['cart'] as $key=>$value){
        if($key==$id){
            $flag=true;
            $value+=1;           
            
            echo "Product id ".$key." is now Qty=".$value;
            $_SESSION['cart'][$key]=$value;
        
        }
    }
    if ($flag==false){
        echo "Product id ".$id."is now Qty = 1";
        $_SESSION['cart'][$id]=1;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Index</title>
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
			<div id = "subcontainerforproduct">
			<?php 
			include 'DBConnection.php';
			$viewsql="SELECT * FROM product_tb";
			echo "<table border ='1' align='center'>";
			echo"<tr><td>pid</td><td>pname</td><td>category</td><td>instock</td><td>price</td><td>Image</td><td>Buy</td></tr>";
			foreach ($db-> query($viewsql) as $row){
			    //echo $row[0].">>>".$row[1].">>>".$row[2].">>>".$row[3]."<br>";
			   // echo  $row['pid']. ">>>".$row['pname'].">>>".$row['category'].">>>".$row['instock']."<br>";
			    echo "<tr>";
			    echo "<td>".$row['PID']."</td>";
			    echo "<td>".$row['PName']."</td>";
			    echo "<td>".$row['Category']."</td>";
			    echo "<td>".$row['Instock']."</td>";
			    echo "<td>".$row['Price']."</td>";
			    echo "<td><img src= 'img/". $row['Image']."' width='80px' height='50px'></td>";
			    echo "<form action='' method='post'>"; 
			    echo "<input type='hidden' name='pid' value='".$row['PID']."'>";
			    echo "<td><input type='submit' name='addtocart' value='Add to Cart'></td>";
			    echo "</form>";
			    echo "</tr>";
			}
			echo "</table>";
			?>
			<form action="checkout.php" method="post">
				<input type="submit" name="checkout" value="Checkout Now">
				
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