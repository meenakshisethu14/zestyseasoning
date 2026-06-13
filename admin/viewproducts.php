<?php
session_start();
$user=$_SESSION['userid'];
include("../shares/db/mydatabase.inc");
include("top.php");
?>
<html>
<head>
<title>Design Details</title>
<style>
table
{
    border: 2px solid #111;
  border-radius:1px;
    border:5px solid #061c38 ;
    
    margin-left: 0px;
    height:550px;
}     
th
    {
        background-color: #1d536c;
        color: #5ebebd;
        height: 50px;
        font-size: 20px;
        text-align: center;;
    }
    td{
      text-align: center;
        color: #0f3551;
        font-size: 19px;
        background-color: #4499a3;
    }
    tr
    {
        height: 30px;
        border-bottom: 1px solid #ddd;
    }
    body{
 background-color:white;
        background-size: cover;
      background-position: center;
      min-height: 800px;">
    }

</style>
</head>
<?php
   
        
$sql="select * from tbl_tools ";
$tbl=getDatas($sql);
    
if($tbl==null)
{
  echo"no datas";
}
else
{
  ?>
  <h1 style="position: relative;left:150px;top:60px;color:#2e7588;">PRODUCT ITEMS</h1>
  <table border="4"style="position:relative;left:150px;width:1300px;top:80px;">
  <tr>
  <th>IMAGE</th>
  <th>NAME</th>
  <th>CATEGORY</th> 
  <th>DESCRIPTION</th>
       <th>PRICE</th>
  <th>QUANTITY</th>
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
<td><?php echo $tbl[$i][4];?></td>
<td><?php echo $tbl[$i][5];?></td>
<td><?php echo $tbl[$i][6];?></td>
<td><a href="?id=<?php echo $tbl[$i][0];?>& mode=app"><font color="#061c36" size="5">REMOVE</font></a>&emsp;</td>
</tr>
<?php
}
}
?>
  
</table>
    
<?php

if(isset($_GET['id'])){

  $id1=$_GET['id'];
  //$m=$_GET['mode'];
  //echo $id;
  //echo $m;
 
    $sql="delete from tbl_tools where tool_id='$id1' ";
    setDatas($sql);
    
    msgbox('success');
    nextpage('viewproduct.php');
 
}
?>
       
        