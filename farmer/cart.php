<?php session_start();
$user=$_SESSION['userid'];
 include_once("../shares/db/mydatabase.inc");?>
<?php include("top.php");?>

<head>
<style>
   
input,textarea,select{
                border: 2px solid;
             border-radius: 4px;
             width: 100%;
           
             
            }
            label{
                color: green;
                font-size: 20px;
            }
            table{
                padding-bottom:1em;
                width: 500px;
                height: 200px;
            }
            .div1 {
    border-radius: 5px;
    background-color: #f2f2f2;
    margin: auto;
   padding: 30px;
    width:50%;
}
input[type=submit] {
    background-color: tomato;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    float: right;
    width:100px;
}

input[type=submit]:hover {
    background-color: #ac2925;
}
    </style>
</head>
<?php 
if(isset($_POST['id']))
{
    
    date_default_timezone_set('Asia/Calcutta');
$date1 = date("Y-m-d");// current date
    $a=$_POST['id'];
    //echo $a;
$no=$_POST['no'];
$sql="select * from tbl_tools where tool_id='$a'";		
		$tbli=getDatas($sql);
	//$sql2="select * from tbl_retailer where ret_email='$user'";
      //  $tblr=getDatas($sql2);
       //$ret_id=tblr[0][0];
    $date=date(d-m-yyyy);
    $tool_id=$tbli[0][0];
    $amnt=$tbli[0][5];
       //$orderm_id=uniqid();
    $tot=$no*$amnt;
    //$p=$tbli[0][1];
    $seller=$tbli[0][1];
    $img=$tbli[0][7];
	$q=$tbli[0][6];
    $sql="select fid from tbl_farmer where email='$user'";
    $tbl1=getDatas($sql);
    $sid=$tbl1[0][0];
	if($q<=0){
		echo "<div style='position:relative;top:250px;left:620px;'><font color='red'>Sorry No Stock available...</font></div>";
	}
	else if($q<$no)
	{
		echo "<div style='position:relative;top:250px;left:620px;'><font color='red'>Available quantity:".$q.". If u need more wait for two days...</font></div>";
	}
	else{
        $sql="select order_id,num  from tbl_tools_order where tool_id='$tool_id' and fid='$sid' and pay_status='pending'";
$tbl3=getDatas($sql);
        if($tbl3==null)
        {
    
$sql3="INSERT INTO `tbl_tools_order`(`tool_id`, `fid`, `num`, `amount`, `img`, `pay_status`, `order_date`, `del_status`,`del_address`) VALUES  ('$tool_id','$sid','$no','$amnt','$img','pending','pending','processing','')";
setDatas($sql3);
            
echo "<script>alert('successfully  added to your cart!!!')</script>";
nextpage('view_cart.php');
        }
        else{
            $qun=$tbl3[0][1];
            $qq=$qun+$no;
              $sql="update tbl_tools_order set num='$qq' where cid='$a' and fid='$sid'";
            setDatas($sql);

echo "<script>alert('successfully  added to your cart!!!')</script>";
nextpage('view_cart.php');
        }
 
   
}
}

?>