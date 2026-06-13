<?php
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
include("top.php");
?>
<br><br><br><br><br><br><br><br><br><br>
<head>
<style>
 table{
                   border: 3px solid ;
                   border-radius: 1px;
                   width:2500px;
                   margin-left:0px;
                   
               }
               th {
    background-color: #17c3a2;
    color: white;
    height: 50px;
   text-align:center; 
   width: 1000px;
}
tr{
    height: 20px;
    border-bottom: 1px solid #ddd;
     text-align: center;
}
    
    
     body{
         background-color:;
        background-size: cover;
        background-repeat: no-repeat;
        height: 1500px;    
    }
    td{
        font-size: 18px;
        color: black;
        background-color: cadetblue;
    }

    </style>
</head>


<body>

<!-- //products-breadcrumb -->
<div class="left-ads-display py-lg-4 col-lg-9" style="position:relative;left:150px;top:-50px">
                  <div class="row">

<?php
                      $sql="select * from tbl_seller where email='$user'";
                      $tb=getDatas($sql);
                      $id=$tb[0][0];
$sql="select tbl_tools.*,tbl_tools_order.* from tbl_tools join tbl_tools_order on tbl_tools.tool_id=tbl_tools_order.tool_id where tbl_tools.sid='$id' and tbl_tools_order.pay_status='paid'";
$tbl=getDatas($sql);
if($tbl==null){
echo "<div style='position:relative;top:250px;'><font color='red'>NO ORDERS PLACED...</font></div>";

}
else
{
    
    ?>
                      <h1 style="position: relative;left:490px;top:-170px;color:#17c3a2;"> ORDERS</h1>
	<table border="3" style="position:relative;left:50px;top:-160px;width:1300px;color:white;">
                          <tr>
                          <th>IMAGE</th> 
                          <th>FARMER NAME</th>
                          <th>MOBILE NUMBER</th>
                          <th>PRODUCT</th>
                          <th>QUANTITY</th>
                          <th>TOTAL AMOUNT</th>                     
                          <th>ORDER DATE</th>  
                          <th>PAYMENT TYPE</th>                              
                          <th>ORDER STATUS</th>  
                          <th>DELIVERY ADDRESS</th> 
                         
                          <th>UPDATE</th>     
                          </tr>
                          <?php
    
for($i=0;$i<count($tbl);$i++)
{
	
	for($j=0;$j<count($tbl[$i]);$j++)
	{ 
		
    }
    $q= $tbl[$i][12];
    $am= $tbl[$i][6];
    $tot=$q*$am;
    $cid=$tbl[$i][11];

            $sql="SELECT `name`, `phone` FROM `tbl_farmer` WHERE `fid`='$cid'";
    $t=getDatas($sql);
    $name=$t[0][0];
    $phone=$t[0][1];
?>
<tr>
    <td><img src="<?php echo $tbl[$i][7];?>" width="100" height="100"></td>
    <td><b><?php echo $name;?></b></td>
    <td><b><?php echo  $phone;?></b></td>
    <td><b><?php echo $tbl[$i][2];?></b></td>
    <td><b><?php echo $tbl[$i][11];?></b></td>
    <td><b><?php echo $tot;?></b></td>
    <td><b><?php echo $tbl[$i][16];?></b></td>
    <td><b><?php echo $tbl[$i][15];?></b></td>
    <td><b><?php echo $tbl[$i][16];?></b></td>
    <td><b><?php echo $tbl[$i][17];?></b></td>
    <td><b>
<a href="update_status.php?id=<?php echo $tbl[$i][9];?>"><font color="white">UPDATE</font></a></b>
</td>
</tr>

    
  <?php
}}
    ?>
  </table>