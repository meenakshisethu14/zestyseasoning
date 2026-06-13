<?php 
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
include("top.php");
?>

<html>
<head>
<style>
input[type=text],select{
             border: 2px solid green;
             border-radius: 4px;
             width: 70%;
             height:50px;
             font-size: 20px;
            }
    textarea{
        border: 2px solid #25330f;
             border-radius: 4px;
             width: 70%;
             height:120px;
             font-size: 20px;
    }
            
            label{
                color: #d4c9b4 ;
                font-size: 20px;
                left:150px;
            }
            table{
                padding-bottom:1em;
                width: 800px;
                height: 500px;
            }
            input[type=submit],input[type=reset] {
    background-color: #b78c56;
    color: #741102;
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
    background-color: #929079;
}
 .card{
  background-color:#042d29;
    box-shadow: 0 4px 8px 0 rgba(0,0,0,0.9);
  width:800px;
    height:1000px;
  margin: auto;
     left:-30px;
    
 
  font-family: arial;
    
}



 body{
        background:url(../common/bg1.jpg) no-repeat top fixed ;
        background-size:cover;
        height: 1100px;
        
    }        
    </style>

    
</head>
  <?php  date_default_timezone_set('Asia/Calcutta');
$date1 = date("Y-m-d");// current date
    ?>
<body>
    <br>
    <br>
    <div class="card">



<h1 style="position: relative;top:80px;left:300px;color:white;">ADD CROPS </h1>

        <form action=" " method="post" enctype="multipart/form-data">
            <table style="position: relative;left:40px;width:900px;top:100px">
                <tr>
                    <td>
                        <label>CROP NAME</label>
                    </td>
                    <td>
                        <input type="text" name="name" onkeypress="return verifyText(event,'err')"  required="">
                      </td>
                </tr>
           <tr><td></td></tr>
           
                    
                
                 <tr>
                    <td>
                         <label>CATEGORY </label>
                    </td>
                    <td>
                        <select name="category">
                            <option value="">--select---</option>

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
                </tr> <tr><td></td></tr>
              
                

                 <tr>
                    <td>
                        <label>DESCRIPTION</label>
                    </td>
                    <td>
                        <textarea name="des" required=""></textarea>
                    </td>
                </tr> <tr><td></td></tr>
                 <tr>
                    <td>
                        <label> PRICE</label>
                    </td>
                    <td>
                        <input type="text" name="price" required="">
                      </td>
                </tr>
                <tr><td></td></tr>
                  <tr>
                    <td>
                        <label> QUANTITY</label>
                    </td>
                    <td>
                        <input type="text" name="qun" required="">
                      </td>
                </tr>
                <tr><td></td></tr>
                <tr><td></td></tr>
<tr>
                    <td>
                        <label> IMAGE </label>
                    </td>
                    <td>
                        <input type="file" name="file" required="">
                        
                      </td>
                </tr>
        
                <tr>
                    <td>
                    <input TYPE="submit" NAME="submit" VALUE="SUBMIT" />
                   
  <input TYPE="RESET" NAME="cancel" VALUE="CANCEL" style="position:relative;left:300px;"/>
            </td>
            </tr>
            </table>
            
            
        </form>
                                   
            </div>
        <div class="clearfix"></div>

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
      move_uploaded_file($_FILES["file"]["tmp_name"],"$fldr/" . $_FILES["file"]["name"]);
      

      $mv_name = $_FILES["file"]["name"];   
      $mv_type = $_FILES["file"]["type"];
        $fname=$fldr."/".$mv_name;
      $mv_size = $_FILES["file"]["size"];
      
       $n1=$_POST['name'];
       $n2=$_POST['category'];
      $n3=$_POST['des'];
      $n4=$_POST['price'];
      $n5=$_POST['qun'];
      
           // $n6=$_POST['cat'];
      $n6=$_POST['file'];
        
        $sql="select * from tbl_farmer where email='$user'";
        $tb=getDatas($sql);
        $id=$tb[0][0];
        
  $sql="select ifnull(max(crop_id),0)+1 from tbl_crop";
      $tbl=getDatas($sql);
    $sql="INSERT INTO `tbl_crop`(`crop_id`, `fid`, `name`, `category`, `description`, `price`, `stock`, `image`) VALUES('$tbl[0][0]','$id','$n1','$n2','$n3','$n4','$n5','$fname')";
    setDatas($sql);
      
      msgbox('successfully uploaded');

    }
  }

?>