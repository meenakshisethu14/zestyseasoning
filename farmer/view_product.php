<?php
session_start();
$user=$_SESSION['userid'];
include("../shares/db/mydatabase.inc");
include("top.php");
?>
<head>
<style>
                             

table
{
	
	border:2px solid #929079;
	border-collapse;collapse;
    border-radius: 6px;
}
th
{
	color:#d4c9b4;
	background-color:#042d29;
    height: 50px;
    text-align:center;
    
}
    
   td{
       	color:#d4c9b4;
	background-color:#042d29;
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
    
     $sql="select * from tbl_crop where crop_id='$id'";
$tbl=getDatas($sql);
        $id=$tb[0][0];

$sql="select * from tbl_crop where category='$m'";
$tbl=getDatas($sql);
if($tbl==null)
{
   echo "<div style='position:relative;top:350px;color:#741102;left:620px;font-size:25px;'>NO CROPS ADDED.......</div>";}
else
{
	?>
	<h1 style="position: relative;left:600px;top:120px;color:#741102;">VIEW CROPS</h1>
	<table border="4"style="position:relative;left:100px;width:1250px;top:160px;">
	<tr>
	
	<th>IMAGE</th>	
	<th>PRODUCT NAME</th>
	<th>CATEGORY</th>
	<th>PRICE</th>
	<th>QUANTITY</th>
	<th>DESCRIPTION</th>
        <th>EDIT</th>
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

<td><img src="<?php echo $tbl[$i][7]; ?>" width="100" height="100"></td>

<td><?php echo $tbl[$i][2];?></td>
<td><?php echo $tbl[$i][3];?></td>
<td><?php echo $tbl[$i][5];?></td>
<td><?php echo $tbl[$i][6];?></td>
<td><?php echo $tbl[$i][4];?></td>
    <td><a href="update_amount.php?id=<?php echo $tbl[$i][0];?>" class="ss" >EDIT</a></td>
    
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
    $sql="delete from tbl_crop where crop_id='$d'";
    setDatas($sql);
    nextpage("view_product.php?mode=".$mode);
}

?>