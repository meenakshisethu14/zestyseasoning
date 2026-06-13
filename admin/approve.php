<?php
include("../shares/db/mydatabase.inc");
include("top.php");
?>
<head><style>

                                        

table
{
	width:100px;
	height:100px;
	border:2px solid #061c36;
}
th
{
	color:#5ebebd;
	background-color:#1d5e6c;
    text-align:center;
    height: 50px;
    background-color: #1d5e6c;
}
    
   td{
   	text-align:center;
       color: #0f3551;
       font-size: 18px;
       	border:2px solid #061c36;
       background-color: #4499a3;
   }tr{
   	text-align:center;
   }
</style>
</head>
<div style="position:relative;border:groove;width:200px;height:80px;border-radius:8px;background-color:#1d536c;top:50px;left:50px;">
<br>
&emsp;&emsp;<a href="viewfarmer_reg.php">NEW REGISTRATIONS</a>

<?php
$sql="select tbl_login.*,tbl_farmer.* from tbl_login JOIN tbl_farmer ON tbl_login.username=tbl_farmer.email where tbl_login.status='1' " ;
                     $tbl=getDatas($sql);
if($tbl==null)
{
    echo "<div style='position:relative;top:150px;left:620px;'><font color='black'>NO NEW REGISTRATIONS...</font></div>";

}
else
{
    ?>
<h1 style="position:relative;left:100px;top:60px;color:#2e7588;">FARMERSINFO </h1>
    <table border="1"style="position:relative;left:100px;top:70px;width:1100px;">
    <tr>
    <th>NAME</th>
    <th>ADDRESS</th>
    <th>CITY</th>
    <th>DISTRICT </th>
    <th>IMAGE</th>
    <th>PHONE</th>
    <th>GENDER</th>
    <th>AGE</th>
    <th>EMAIL</th>
    <th colspan="2">DELETE</th>
    </tr>
    <?php
        for($i=0;$i<count($tbl);$i++)
    {
for($j=0;$j<count($tbl[$i]);$j++)
{
}
    ?>

<tr>

<td><?php echo $tbl[$i][5];?></td>
<td><?php echo $tbl[$i][6];?></td>
<td><?php echo $tbl[$i][7];?></td>
<td><?php echo $tbl[$i][8];?></td>
    <td><img src="<?php echo $tbl[$i][9]; ?>" width="100" height="100"></td>

<td><?php echo $tbl[$i][10];?></td>
    <td><?php echo $tbl[$i][11];?></td>

    <td><?php echo $tbl[$i][12];?></td>
        <td><?php echo $tbl[$i][13];?></td>
  
  
<td><?php echo $tbl[$i][14];?></td>
<td>
<a href="?id=<?php echo $tbl[$i][0];?>& mode=app"><font color="#061c36" size="5">REMOVE</font></a>&emsp;
</td>

</tr>


<?php
}
}

?>
    
</table>
<?php

if(isset($_GET['id'])){

  $id=$_GET['id'];
  $m=$_GET['mode'];
  //echo $id;
  //echo $m;
 
    $sql="delete from tbl_farmer where email='$id' ";
    setDatas($sql);
    $sql="delete from tbl_login where username='$id' ";
    setDatas($sql);
    msgbox('success');
    nextpage('approve.php');
 
}
?>