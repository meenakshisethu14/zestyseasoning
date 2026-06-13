<?php 
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");?>
 <?php include("top.php"); ?>
 <head>
<style>
 table{
                   border: 2px solid #111;
                   border-radius: 1em;
                   width: 80%;
                   margin-left:0px;
                   
               }
               th {
    background-color: #17c3a2;
    color: white;
    height: 40px;
                   text-align: center;
}
tr{
    height: 30px;
    border-bottom: 1px solid #ddd;
}
     body{
        background:url(../common/bg1.jpg) no-repeat top fixed ;
        background-size:cover;
        height: 1100px;
        
    }
    td{
        background-color: antiquewhite;
        color: black;
        font-size: 20px;
        text-align: center;
    }
    </style>
 </head><?php
 $sql="select user_id,name from tbl_user where email='$user'";
    $tbl1=getDatas($sql);
    $sid=$tbl1[0][0];
    $sn=$tbl1[0][1];
$sql="select *,sum(amount*num) from tbl_plant_order where user_id='$sid' and pay_status='paid' group by plant_id " ;
                     $tbl=getDatas($sql);
 if($tbl==null){
				echo "<div style='position:relative;top:100px;left:620px;font-size:30px'><font color='red'>NO OREDRS...</font></div>";

}
else
{  
				
?>
			                     
	
	<h1 style="position:relative;left:620px;top:120px;color:red;">PLANT ORDERS</h1>

  <table border="1"style="position:relative;left:150px;top:150px;border-color:white;color:white;">
    <tr>
         <th>IMAGE</th>
    <th>PRODUCT NAME</th>
         
    <th>AMOUNT</th>
    <th>QUANTITY</th>
   
    <th>ORDER DATE</th>
        <th>DELIVERY STATUS</th>
   
    
    </tr>
    <?php
        for($i=0;$i<count($tbl);$i++)
    {
for($j=0;$j<count($tbl[$i]);$j++)
{
    
}
     $pid=$tbl[$i][1];
//      echo $pid;
//      
       $sql="select * from tbl_plant where plant_id='$pid'";
       $tbl2=getDatas($sql);    
        $pname=$tbl2[0][2];
        
        $brand=$tbl1[0][0];
        $num=$tbl[$i][3];
        $am=$tbl[$i][4];
        $tot=$num*$am;
    ?>

<tr>
    <td><img src="<?php echo $tbl[$i][5];?>" width="50" height="50"></td>
<td><?php echo $pname;?></td>

<td><?php echo $tot;?></td>
<td><?php echo $tbl[$i][3];?></td>
<td><?php echo $tbl[$i][7];?></td>
<td><?php echo $tbl[$i][8];?></td>
      </tr>



<?php
    }
}

?>
    
</table>
<?php

?>
					