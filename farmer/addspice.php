<?php 
session_start();
$user=$_SESSION['userid'];
include("../shares/db/mydatabase.inc");
include("top.php");
    ?>


<br><br>

<html>
    <head>
        <title> ADD PRODUCT</title>    
        <style>
        input[type=text],select{
             border: 2px solid green;
             border-radius: 4px;
             width: 70%;
             height:50px;
             font-size: 20px;
            }
    textarea{
        border: 2px solid green;
             border-radius: 4px;
             width: 70%;
             height:120px;
             font-size: 20px;
    }
            
            label{
                color: black;
                font-size: 20px;
                left:150px;
            }
       
            input[type=submit],input[type=reset] {
    background-color: tomato;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    float: right;
    width:100px;
    position: relative;
    left:90px;
}

input[type=submit]:hover,input[type=reset]:hover {
    background-color: #ac2925;
}



        </style>
    </head>
    <body>
        <center>
        <h2>ADD PRODUCT</h2>
        <form action="" method="post" enctype="multipart/form-data">
        <table>
            <tr>
                <td>
                    <label>NAME</label>
                </td>
                <td>
                    <input type="text"  name="pname">
                </td>
            </tr>
            <tr>
                <td>
                    <label>CATEGORY</label>
                </td>
                <td>
                    <select name="category">
                        <?php 
                            $sql="select * from tbl_category";
                            $tbl=getDatas($sql);
                            foreach($tbl as $dt){
                            ?>
                            <option value="<?php echo $dt[1];?>"><?php echo $dt[1];?></option>
                            <?php
                            }
                            ?>
                        
                    </select>
                </td>
            </tr>
            <tr>
                <td>
                    <label>QUANTITY</label>
                </td>
                <td>
                    <input type ="number" name ="quantity" >
                </td>
            </tr>
            <tr>
                <td>
                    <label>AMOUNT</label>
                </td>
                <td>
                    <input type ="text" name ="amount" >
                </td>
            </tr>
            
            <tr>
                <td>
                    <label>DESCRIPTION</label>
                </td>
                <td>
                    <textarea name="description"></textarea>
                </td>
            </tr>
            <tr>
                <td>
                    <label>IMAGE</label>
                </td>
                <td>
                    <input type="file"name="file">
                </td>
                
           <tr>
            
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
			
			 $n1=$_POST['pname'];
            $n2=$_POST['category'];
			$n3=$_POST['quantity'];
			$n4=$_POST['amount'];
			
            $n5=$_POST['description'];
			$n6=$_POST['file'];
			
			
date_default_timezone_set('Asia/Culcutta');
		$d=date('d-m-Y');
 $sql="select * from tbl_farmer where email='$user'";
        $tb=getDatas($sql);
        $id=$tb[0][0];

           $sql="select ifnull(max(prdt_id),0)+1 from  tbl_product";
             $tbl=getDatas($sql);
            $id=$tbl[0][0];
            
            $sql="INSERT INTO `tbl_product`(`prdt_id`, `fid`, `pname`, `category`, `quantity`, `amount`, `description`, `file`)VALUES('$tbl[0][0]','$id','$n1','$n2','$n4','$n3','$n5',
            '$fname') ";
            
        
            setDatas($sql);
            
            msgbox("Successfully uploaded ...");
            
        
    }
    
}
        }
    


?>