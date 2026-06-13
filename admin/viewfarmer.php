<?php
include_once("../shares/db/mydatabase.inc");
include("top.php");
?>
<?php
$sql="select * from tbl_farmer";
$tbl=getDatas($sql);
if($tbl==null)
{
  echo"farmer not registered";
}
else
 {
    
 
?>
<center>
<table>
    <thead>
        <tr>
        <th>NAME</th>
        <th>ADDRESS</th>
        <th>CITY</th>
        <th>DISTRICT</th>
        <th>IMAGE</th>
        <th>PHONE</th> 
        <th>GENDER</th>
        <th>AGE</th>    
        <th>EMAIL</th>    
        </tr>
    </thead>
<?php
     for($i=0;$i<count($tbl);$i++)
     {
         for($j=0;$j<count($tbl[$i]);$j++)
         {
             
         
     }
    
    
    ?>
<tbody>
    <tr>
        
            <td><?php echo $tbl[$i][1];?></td>
            <td><?php echo $tbl[$i][2];?></td>
            <td><?php echo $tbl[$i][3];?></td>
            <td><?php echo $tbl[$i][4];?></td>
<td><img src="<?php echo $tbl[$i][5]; ?>" width="100" height="100"></td>
            <td><?php echo $tbl[$i][6];?></td>
            <td><?php echo $tbl[$i][7];?></td>
            <td><?php echo $tbl[$i][8];?></td>
            <td><?php echo $tbl[$i][9];?></td>
            <td><?php echo $tbl[$i][10];?></td>
    </tr>
<?php
}
 }
?>
</tbody>
</table>
</center>