<?php
include("../shares/db/mydatabase.inc");
include("top.php");
?>
<head>
<style>
                                   

table
{
	width:100px;
	height:100px;
	border:2px solid #061c36;
	border-collapse;collapse;
}
th
{
	color:#5ebebd;
	background-color:black;
    text-align:center;
    height: 50px;
    background-color:#1d536c;
}
    
   td{
   	text-align:center;
       color: #0f3551;
       font-size: 18px;
       background-color: #4499a3;
   }tr{
   	text-align:center;
   }
   
</style>
</head>
<?php
$sql="select * from tbl_feedback";
$tbl=getDatas($sql);
if($tbl==null)
{
	echo"no datas";
}
else
{
	?>
	<h1 style="position: relative;left:150px;top:130px;color:#2e7588;">FEEDBACKS </h1>
	<table border="4"style="position:relative;left:150px;width:1100px;top:150px;">
	<tr>
	<th>NAME</th>
	<th>EMAIL</th>
    <th>FEEDBACK</th>
	
	
	</tr>
	<?php
		for($i=0;$i<count($tbl);$i++)
	{
for($j=0;$j<count($tbl[$i]);$j++)
{
}
	?>

<tr>

<td><?php echo $tbl[$i][1];?></td>
<td><?php echo $tbl[$i][2];?></td>
<td><?php echo $tbl[$i][3];?></td>

<?php
}
}
?>
	
</table>
