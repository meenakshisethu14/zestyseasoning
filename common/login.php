<?php
session_start();
include("../shares/db/mydatabase.inc");
include("top.php");
?>
<br>
<br>
        <html>
<head>
    <title>Login Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f0f0f0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .header_section {
            background: #fff;
            color: #2e7588;
            border-bottom: 1px solid #ddd;
            width: 100%;
        }
        .login-container {
            padding: 30px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            width: 280px;
            text-align: center;
            margin: 0 auto; /* Center horizontally */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%); /* Center vertically */
        }
        .login-container input {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 20px;
        }
        .login-container button {
            width: 90%;
            padding: 10px;
            background: #4499a3;
            border: none;
            color: #fff;
            border-radius: 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <form action="" method="post">
            <input type="text" name="username" placeholder="username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="submit">Login</button>
        </form>
    </div>

</body>


</html>
 
<?php
		if(isset($_POST['username']))
		{
		   $a=$_POST['username'];
		   $b=$_POST['password'];
		   
		   $sql="select type,status from tbl_login where username='$a' and password='$b'";
		   $tbl=getDatas($sql);
		   $msg=mysql_error();
		   if($tbl<0)
		   {
			   $msg="inavlid login";
			   echo "<font color='white'>".$msg."</font>";	
		   }
		   if($msg=="")
		   {
			   if(count($tbl)>0)
			   {
				   if($tbl[0][0]==farmer)
				   {
					   if($tbl[0][1]==1)
				   {
				  nextPage( '../'.$tbl[0][0].'/index.php');
                   $_SESSION['userid']=$a;

			   }
			   else
			   {
				   $msg="Sorry!!! You are not eligible for login!!";
				   echo"<script>alert('Sorry!!! You are not eligible for login!!');</script>";
				echo "<script> parent.location.href='../common/login.php'; </script>";
			   }
				   }
				   
				  else if($tbl[0][0]==customer)
				   {
					   
				  nextPage( '../'.$tbl[0][0].'/index.php');
                   $_SESSION['userid']=$a;

			   
				   }
				   else{
				  nextPage( '../'.$tbl[0][0].'/index.php');
                     $_SESSION['userid']=$a;
                  
			   }
			   
			   }
			   else{
				   
				   $msg="invalid";
				   echo"<script>alert('Invalid login !!!');</script>";
				echo "<script> parent.location.href='../common/login.php'; </script>";
			   }
               
		   
		}
       } 
		 
	
		?>
