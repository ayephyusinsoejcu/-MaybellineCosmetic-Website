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
    <div id="subcontainerforproduct">
      <h2>Search Product Information by Name</h2>
			<form method="post" action="">
			Enter product name to search:
			<input type="text" name="sName" size="20"><br>
			<input type="submit" name="Search" value="Search">
			<input type="submit" name="Cancel" value="Cancel">
			</form>
			<?php 
			if(isset($_POST["Search"])){
			    $sn=$_POST["sName"];
			    include 'DBConnection.php';
			    $sql="Select * from product_tb where PName='$sn'";
			    echo "<table border='1' align='center'>";
			    echo "<tr><td>pid</td><td>pname</td><td>category</td><td>in_stock</td><td>price</td><td>Image</td><td>Action</td></tr>";
			    
			    foreach ($db->query($sql) as $row){	
			        echo "<form method='POST' action=''>";
			        echo "<tr>";			       
			        echo "<td><input type='text' name='uid' value='".$row['PID']."'></td>";
			        echo "<td> <input type='text' name='upn' value='".$row['PName']."'></td>";
			        echo "<td><input type='text' name='uca' value='".$row['Category']."'></td>";
			        echo "<td><input type='text' name='uin' value='".$row['Instock']."'></td>";
			        echo "<td><input type='text' name='upr' value='".$row['Price']."'></td>";
			        echo "<td><input type='text' name='uim' value='". $row['Image']."'></td>";
			        echo "<td><input type='submit' name='Update' value='Update'></td>";
			        echo "</tr>";
			        echo "</form>";
			    }			   
			    echo "</table>";			    
			}
			if(isset($_POST["Cancel"])){
			   header("location:searchproducts.php");
			}
			?>
      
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
<?php 
if(isset($_POST["Update"])){
    echo "hello";
    $uid=$_POST["uid"];
    $upn=$_POST["upn"];
    $uca=$_POST["uca"];
    $uin=$_POST["uin"];
    $upr=$_POST["upr"];
    $uim=$_POST["uim"];
    include 'DBConnection.php';
    $sql="Update product_tb Set PName='$upn', Category='$uca', Instock=$uin, Price=$upr, Image='$uim' Where PID=$uid";
    $db->exec($sql);    
}
?>