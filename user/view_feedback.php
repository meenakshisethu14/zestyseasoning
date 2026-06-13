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
	border:2px solid #17c3a2;
	border-collapse;collapse;
}
th
{
	color:#17c3a2
	background-color:BLACK;
    text-align:center;
    height: 50px;
    background-color: burlywood;
}
    
   td{
   	text-align:center;
       color: black;
       font-size: 18px;
       background-color: beige;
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
	<h1 style="position: relative;left:600px;top:60px;color:#17c3a2;">FEEDBACK</h1>
	<table border="4"style="position:relative;left:150px;width:1000px;top:80px;">
	<tr>
	<th>NAME</th>
	
	<th>EMAIL</th>
	<th>REVIEW</th>
	
	<th>DELETE</th>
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
						<td><a href="?id=<?php echo $tbl[$i][0];?>"><font color="red">DELETE</font> </a></td>
</tr>
<?php
}
}
?>
	
</table>

<?php
if(isset($_GET['id'])){
    
    $d=$_GET['id'];
    $sql="delete from tbl_feedback where feedback_id='$d'";
    setDatas($sql);
    nextpage("view_feedback.php");
}

?>