<?php
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
include_once("top.php");
?>
<head>
<style>
                             

table
{
	
	border:2px solid #17c3a2;
	border-collapse;collapse;
    border-radius: 6px;
}
th
{
	color:black;
	background-color:burlywood;
    height: 50px;
    text-align:center;
    
}
    
   td{
       	color:black;
	background-color:beige;
    height: 40px;
   	text-align:center;
   }tr{
   	text-align:center;
   }
   
</style>
</head>
<?php
if(isset($_GET['mode'])){
    
    $m=$_GET['mode'];
    
     $sql="select * from tbl_tools where tool_id='$id'";
$tbl=getDatas($sql);
        $id=$tb[0][0];

$sql="select * from tbl_tools where category='$m'";
$tbl=getDatas($sql);
if($tbl==null)
{
   echo "<div style='position:relative;top:350px;color:blue;left:620px;font-size:25px;'>NO CROPS ADDED.......</div>";}
else
{
	?>
	<h1 style="position: relative;left:600px;top:120px;color:#17c3a2;">VIEW TOOLS</h1>
	<table border="4"style="position:relative;left:100px;width:1250px;top:160px;">
	<tr>
	
	<th>IMAGE</th>	
	<th>PRODUCT NAME</th>
	<th>CATEGORY</th>
	<th>PRICE</th>
	<th>QUANTITY</th>
	<th>DESCRIPTION</th>

	<th>REMOVE</th>
	
</tr>
	<?php
		for($i=0;$i<count($tbl);$i++)
	{
for($j=0;$j<count($tbl[$i]);$j++)
{
}
      
	?>

<tr>

<td><img src="<?php echo $tbl[$i][7]; ?>" width="60" height="100"></td>

<td><?php echo $tbl[$i][2];?></td>
<td><?php echo $tbl[$i][3];?></td>
<td><?php echo $tbl[$i][5];?></td>
<td><?php echo $tbl[$i][6];?></td>
<td><?php echo $tbl[$i][4];?></td>
    
    
                             <td><a href="?id=<?php echo $tbl[$i][0];?>&m=<?php echo $m;?>" class="aa"><button>DELETE</button></a>
				    
						</td>
</tr>
<?php
}
}
}
?>
	
</table>

<?php
if(isset($_GET['id'])){
    
    $d=$_GET['id'];
    $mode=$_GET['m'];
    $sql="delete from tbl_tools where tool_id='$d'";
    setDatas($sql);
    nextpage("view_products.php?mode=".$mode);
}

?>