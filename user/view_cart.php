<?php session_start();
$user=$_SESSION['userid'];
 include_once("../shares/db/mydatabase.inc");?>
<?php include("top.php");?>


<html>
<head>
<style>
  
   
#customers {
  font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid black;
  padding: 8px;
    font-size: 18px;
}

#customers tr:nth-child(even){
    color: white;
    background-color:brown;}

#customers tr:hover {background-color: burlywood;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color:brown;
  color: white;
}
    a{
        text-decoration: none;
    }
  s2
    {
        color: red;
    }
    body
    {
        background-color: ;
        background-size: 1370px;
        background-repeat: no-repeat;
    }
    h3
    {
        color:black;
        font-size: 40px;
    }
     body{
        background:url(images/g1.jpg) no-repeat top fixed ;
        background-size:cover;
        height: 1100px;
        
    }
</style>
</head>
 
<br><br><br><br><br>

    <br>
    <br>

<?php
	
	 $sql="select user_id from tbl_user where email='$user'";
    $tbl1=getDatas($sql);
    $sid=$tbl1[0][0];
$db="select *,sum(amount*num),sum(num) from tbl_plant_order where user_id='$sid' and pay_status='pending' group by plant_id";
$t=getDatas($db);
  if($t==null){
									echo "<div style='position:relative;top:190px;left:720px;font-size:30px'><font color='red'>CART IS EMPTY...</font></div>";

}
else
{  
		
?>
       <body style="position:relative;background-color:cadetblue">
	<h3 style="position: relative;top:10px;left:550px;"><b>VIEW CART</b> </h3> 
	<br><br>
    <div style="position:relative;left:20px;">
				<center><table id="customers" style="position;relative;top:80px;width:1000px;">
					<thead>
						<tr>
							
							<th>PLANT</th>
							<th>PLANT NAME</th>
                            <th>QUANTITY</th>
                            <th>PRICE</th>
							<th>REMOVE</th>
						</tr>
					</thead>

<?php

for($i=0;$i<count($t);$i++)
		{
			
			for($j=0;$j<count($t[$i]);$j++)
			{
			
			}
$total= $t[$i][4];
            $n=$t[$i][3];
                $tot=$total*$n;
            $pr= $t[$i][1];
           // $num= $t[$i][1];
             $sql="select name from tbl_plant where plant_id='$pr'";
    $tbl2=getDatas($sql);
    $pn=$tbl2[0][0];
            
			
	?>
	
				<tbody><tr class="rem1">
						<td class="invert-image"><?php echo "<img src='".$t[$i][5]."'style='position:relative;width:50px;height:50px;'"?></td>
						<td class="invert"><?php echo $pn;?></td>
						<td class="invert"><?php echo $n;?></td>
						<td class="invert">
							 <?php echo $tot;?>
						</td>
						<td><a href="rmv_prd.php?id=<?php echo $t[$i][0];?>&tot=<?php  echo $t[$i][3];?>"><font color="red">DELETE</font> </a></td>
						
						</tr>
	
	<?php 
					}
}
	$db= " select sum(amount*num),sum(num) from tbl_plant_order where user_id='$sid' and pay_status='pending' ";
$tbl=getDatas($db);
	
	$total=$tbl[0][0];
	$num=$tbl[0][1];
    //$t=$total+$num;
					?>
					<tr><td></td><td></td><td><font color="white">TOTAL</font></td><td><?php echo $total;?> </td><td><a href="confirm_plant.php?tot=<?php echo $total;?> & no=<?php echo $num;?>"><B><font color="white">BUY NOW</font></B></a></td></tr>
					




</tbody>
			
                    
                    </table></center>
			

        </div>
    </body>