<?php 
session_start();
if(isset($_POST["btnlogin"])){
    $name= $_POST["txtName"];
    $pw=$_POST["txtPw"];
    
    if($name=="admin" && $pw=="123")
    {
         header("location:index.php");
    }
    elseif($name=="customer" && $pw=="123")
    {
        header("location:home.php");
    }
    else {
        header("location:login.php");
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

  <div id="container">
    <div id="subcontainerforproduct">
      <h2>Login</h2>
      <form method="post">
    <td width="90"><div align="center"><font size="+1" face="Comic Sans MS">User Name:</font></div></td>
    <td width="144"><label>
      <input name="txtName" type="text" id="t1">
    </label></td>
  </tr>
  <tr>
    <td><div align="center"><font size="+1" face="Comic Sans MS">Password:</font></div></td>
    <td><input name="txtPw" type="password" id="p1"></td>
  </tr>
  <tr>
    <td><label>
      <div align="center">
<input name="btnlogin" type="submit" value="Login">
<input name = "btnCancel" type = "submit" value ="Cancel"  >
        </div>
    </label></td>
  </form>
      
    </div>
  </div>
</body>
<div id = "footer">
    <br>
    <i class="fa fa-facebook-f" style="font-size:24px"></i>
    <i class="fa fa-twitter" style="font-size:24px"></i>
    <i class="fa fa-instagram" style="font-size:24px"></i>
    <br><br><br>
    ©2020 by Maybelline. Proudly created with Aye Phyu Sin Soe
  </div>
</html>