<?php
include("../shares/db/mydatabase.inc");
include("top.php");
?>
<head>
<style>
                                   

table
{
	width:1000px;
	height:100px;
	border:2px #061c36;
	border-collapse;collapse;
}
th
{
	color:#5ebebd;
	background-color:#1d536c;
    text-align:center;
    height: 50px;
    
}
    
   td{
   	text-align:center;
       color: #0f3551;
       background-color: #4499a3;
       height: 40px;
   }tr{
   	text-align:center;
   }
   
</style>
</head>
<?php
$sql="select * from tbl_seller";
$tbl=getDatas($sql);
if($tbl==null)
{
	echo"no datas";
}
else
{
	?>
	<h1 style="position: relative;left:80px;top:60px;color:#2e7588;">SELLER DETAILS </h1>
	<table border="4"style="position:relative;left:80px;width:1300px;top:80px;">
	<tr>
    <th>IMAGE</th>
	<th>NAME</th>
<th>ADDRESS</th>
	<th>CITY</th>
	<th>DISTRICT</th>
        <th>LICENSE</th>
	<th>MOBILE</th>
       <th>GENDER</th>
	<th>EMAIL</th>

	
	</tr>
	<?php
		for($i=0;$i<count($tbl);$i++)
	{
for($j=0;$j<count($tbl[$i]);$j++)
{
}
	?>

<tr>
<td><img src="<?php echo $tbl[$i][5]; ?>" width="100" height="100"></td>
<td><?php echo $tbl[$i][1];?></td>
<td><?php echo $tbl[$i][2];?></td>
<td><?php echo $tbl[$i][3];?></td>
<td><?php echo $tbl[$i][4];?></td>
<td><?php echo $tbl[$i][6];?></td>
<td><?php echo $tbl[$i][7];?></td>
<td><?php echo $tbl[$i][8];?></td>
    <td><?php echo $tbl[$i][9];?></td>
</tr>
<?php
}
}
?>
	
</table>
