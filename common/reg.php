
<?php 
include("../shares/db/mydatabase.inc");
include("top.php");
    ?>


<br><br>

<html>
    <HTML>
<HEAD><TITLE>BLOGGER REGISTRATION</TITLE>
<STYLE>
LABEL
{
	COLOR:white;
	FONT-SIZE:100%;
}
INPUT[TYPE=TEXT],[TYPE=DATE],[TYPE=EMAIL],[type=password],TEXTAREA,select
{
	BORDER-RADIUS:4PX;
	background-color:white;
	height:25px;
	width:290px;
	BORDER:1PX SOLID #006699;
}
INPUT[TYPE=SUBMIT],INPUT[TYPE=RESET]
{
	background-color:#CCFF66;
	COLOR:BLACK;
	HEIGHT:35pX;
	WIDTH:100PX;
    border-radius:8px;
}
INPUT[TYPE=SUBMIT]:HOVER,INPUT[TYPE=RESET]:HOVER
{
	background-color:;
}
H1
{
	color:white;
	text-align:center;
	FONT-SIZE:200%;
   
}
TR
    
    
    
{
	HEIGHT:50PX;
}
.CONTAINER
{

	BACKGROUND-COLOR:;
	HEIGHT:590;
}
    body{
        background:url(spices3.jpg) no-repeat top fixed ;
        background-size:cover;
        height: 1100px;
        
    }
	</STYLE>
</HEAD>
        <script src="../common//maha.js"></script>
<BODY>
    <div style="position:relative;border:groove;width:800px;height:825px;top:0px;left:275px; background-image:url(bg1.jpg)"><br>
<DIV CLASS="CONTAINER">
<H1>CUSTOMER REGISTRATION</H1>
    <div id="err" style="color:#ffd700;height: 20px"></div>
    <head>
        <title> REGISTRATION FORM</title>    
    </head>
    <body>
        <center>
        
        <form action="" method="post">
        <table>
            <tr>
                <td>
                    <label>NAME</label>
                </td>
                <td>
                    <input type="text"  name="name" required onkeypress="return verifyText(event,'err')">
                </td>
            </tr>
            <tr>
                <td>
                    <label>GENDER</label>
                </td>
                <td>
            <input type="radio" name="gender" value="male"><font color="white">male</font>
                    <input type="radio" name="gender" value="female"><font color="white">female</font>
                </td>
            </tr>
            <tr>
                <td>
                    <label>ADDRESS</label>
                </td>
                <td>
                    <textarea name="address"></textarea>
                </td>
            </tr>
            <tr>
                <td>
                    <label>CITY</label>
                </td>
                <td>
                    <input type ="text" name ="city" required onkeypress="return verifyText(event,'err')">
                </td>
            </tr>
            <tr>
                <td>
                    <label>DISTRICT</label>
                </td>
                <td>
                
                        <select name="district">
                        <option value="Kasargod">KASARGOD</option>
                        <option value="Kannur">KANNUR</option>
                        <option value="Wayanad">WAYANAD</option>
                        <option value="Kozhikode">KOZHIKODE</option>
                        <option value="Malappuram">MALAPPURAM</option>
                        <option value="Palakkad">PALAKKAD</option>        
                        <option value="Thrissur">THRISSUR</option>
                        <option value="Ernakulam">ERNAKULAM</option>
                        <option value="Idukki">IDUKKI</option>
                        <option value="Kottayam">KOTTAYAM</option>
                        <option value="Alappuzha">ALAPPUZHA</option>
                        <option value="Pathanamthitta">PATHANAMTHITTA</option>
                        <option value="Kollam">KOLLAM</option>
                        <option value="Thiruvananthapuram">THIRUVANANTHAPURAM</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>
                    <LABEL>PINCODE</LABEL>
                </td>
                <td>
                    <input type="text" name="pincode"  required pattern="^\d{3}\d{3}$" title="must contain 6 numbers">>
                </td>
            <tr>
                <td>
                    <label>PHONE NO</label>
                </td>
                <td>
                    <input type="text" name="phnno" required pattern="^\d{4}\d{3}\d{3}$" title="must contain 10 numbers">
                </td>
            </tr>
            <tr>
                <td>
                    <label>MAIL</label>
                </td>
                <td>
                    <input type="email" name="email">
                </td>
            </tr>
            
                        <tr>
                <td>
                    <label>LOCATION</label>
                </td>
                <td>
                    <textarea name="location"></textarea>
                </td>
            </tr>
            <tr>
                <td>
                    <label>PASSWORD</label>
                </td>
                <td>
                    <input type="password" name="password">
                </td>
            </tr>
            <tr>
                <td>
                    <label>CONFIRM PASSWORD</label>
                </td>
                <td>
                    <input type="password" name="cpassword">
                </td>
            </tr>
            <tr>
                <td>
                    
                </td>
                <td>
                    <input type="submit">
                </td>
            </tr>
        </table>
        
        </form>
        
        </center>
    </body>

</html>
     
<?php
if(isset($_POST['name'])){
    $name=$_POST['name'];
    $gender=$_POST['gender'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $district=$_POST['district'];
    $pincode=$_POST['pincode'];
    $phone=$_POST['phnno'];
    $email=$_POST['email'];
    $location=$_POST['location'];
    $password=$_POST['password'];
    $cpassword=$_POST['cpassword'];

$sql="select * from tbl_cust where email='$email'";
$tbl=getDatas($sql);
$em1=$tbl[0][0];
if($password!=$cpassword)
{
    msgbox('password mismatch');
}
elseif($em1>0)
{
    msgbox('Email id already exists');
}
else
{
    $sql="select ifnull(max(cid),0)+1 from tbl_cust";
    $tbl=getDatas($sql);
$sql="insert into tbl_cust values('$tbl[0][0]','$name','$gender','$address','$city','$district','$pincode','$phone','$email','$location')";
   setDatas($sql);
    $sql="insert into tbl_login values('$email','$password','customer','1')";
    setDatas($sql);
    msgbox('Sucessfully Registerd');
    nextpage('login.php');
}
}
?>