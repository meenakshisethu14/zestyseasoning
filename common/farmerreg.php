<?php 
include("../shares/db/mydatabase.inc");
include("top.php");
    ?>


<br><br>



<html>
    <head>
            <HTML>
<HEAD>
<STYLE>
LABEL
{
	COLOR:white;
	FONT-SIZE:100%;
}
INPUT[TYPE=TEXT],[TYPE=DATE],[TYPE=EMAIL],[type=password],[type=file],TEXTAREA,select
{
	BORDER-RADIUS:4PX;
	background-color:#568f7c;
	height:25px;
	width:290px;
	BORDER:1PX SOLID #bdd1bd;
}
INPUT[TYPE=SUBMIT],INPUT[TYPE=RESET],
{
	background-color:#568f7c;
	COLOR:BLACK;
	HEIGHT:35pX;
	WIDTH:100PX;
    border-radius:8px;
}

INPUT[TYPE=SUBMIT]:HOVER,INPUT[TYPE=RESET]:HOVER
{
	background-color:#173c4c;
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
<H1>FARMER REGISTRATION</H1>
    <div id="err" style="color:#ffd700;height: 20px"></div>
        

    <body>
        <center>
        <form action="" method="post" enctype="multipart/form-data">
            
        <table>
            <tr>
                <td>
                    <label>NAME</label>
                </td>
                <td>
                    <input type="text"  name="name" required onkeypress="return verifyText(event,'err')"></
                td>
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
                    <label>IMAGE</label>
                </td>
                <td>
                    <input type="file"name='file'>
                </td>
                
           <tr>
                <td>
                    <label>PHONE NO</label>
                </td>
                <td>
                    <input type="text" name="phone"required pattern="^\d{4}\d{3}\d{3}$" title="must contain 10 numbers">
                </td>
            </tr>
            <tr>
                <td>
                    <label>GENDER</label>
                </td>
                <td>
            <input type="radio" name="gender" value="male"><font color="black">male</font>
                    <input type="radio" name="gender" value="female"><font color="black">female</font>
                </td>
            </tr>
            <tr>
                <td>
                    <label>AGE</label>
                </td>
                <td>
                    <input type="text" name="age">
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
                    <label>PASSWORD</label>
                </td>
                <td>
                    <input type="password" name="password"    onclick="a()" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"  class="abcd" required ><span id="txt1"></span></td>>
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
                    <input type="submit" name="submit" value="submit">
                    <input type="reset" name="reset" value="reset">
                    
                </td>
            </tr>
        </table>
        
        </form>
        </center>
            </body>

</html>
     
<?php
$fldr = "../uploads";
	$allowedExts = array("jpg", "gif", "jpeg","mp4");
	$extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
	$f=$_FILES["file"]["name"];
	
	$size = $_FILES["file"]["size"];
	if($_FILES["file"]["size"] > 5000000)
	{
		die("File Size is ".($size/1000000)."MB, Maximum allowed size is 5MB");
	}
	if ((($_FILES["file"]["type"] == "image/jpg")
	|| ($_FILES["file"]["type"] == "image/jpeg")
	|| ($_FILES["file"]["type"] == "image/gif")
	|| ($_FILES["file"]["type"] == "video/mp4"))
	
	&& ($_FILES["file"]["size"] <= 50000000)
	&& in_array($extension, $allowedExts)){
		if ($_FILES["file"]["error"] > 0)
		{
			echo "Return Code: " .$_FILES["file"]["error"]. "<br />";
		}
		else
		{
		if (file_exists("$fldr/" .$_FILES["file"]["name"]))
		{
			echo $_FILES["file"]["name"] . " already exists. ";
		}
		else
		{
			move_uploaded_file($_FILES["file"]["tmp_name"],"$fldr/" . $_FILES["file"]["name"]);
			

			$mv_name = $_FILES["file"]["name"];		
			$mv_type = $_FILES["file"]["type"];
				$fname=$fldr."/".$mv_name;
			$mv_size = $_FILES["file"]["size"];

    $name=$_POST['name'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $district=$_POST['district'];
    $image=$_POST['file'];
    $phone=$_POST['phone'];
    $gender=$_POST['gender'];
    $age=$_POST['age'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $cpassword=$_POST['cpassword'];
    $submit=$_POST['submit'];

$sql="select * from tbl_farmer where email='$email'";
$tbl=getDatas($sql);

    $sql="select ifnull(max(cid),0)+1 from tbl_farmer";
    $tbl=getDatas($sql);
$sql="insert into tbl_farmer values('$tbl[0][0]','$name','$address','$city','$district','$fname','$phone',
'$gender','$age','$email')";

   setDatas($sql);
    $sql="insert into tbl_login values('$email','$password','farmer','0')";
    setDatas($sql);
    msgbox('Sucessfully Registerd');
    nextpage('login.php');
}
}
        }
?>