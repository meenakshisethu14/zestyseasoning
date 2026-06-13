<?php
include_once("../shares/db/mydatabase.inc");
include("top.php");
?>
<?php
$sql="select * from tbl_product";
$tbl=getDatas($sql);
if($tbl==null)
{
  echo"SPICES NOT AVAILABLE";
}
else
 {
    
 
?>
<table>
    <thead>
        <tr>
        <th>NAME</th>
        <th>TYPE</th>
        <th>QUANTITY</th>
        <th>AMOUNT</th>
        <th>DESCRIPTION</th>
        <th>IMAGE</th>
           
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
        <td>
            <td><?php echo $tbl[$i][1];?></td>
            <td><?php echo $tbl[$i][2];?></td>
            <td><?php echo $tbl[$i][3];?></td>
            <td><?php echo $tbl[$i][4];?></td>
            <td><?php echo $tbl[$i][5];?></td>
            <td><?php echo $tbl[$i][6];?></td>
            <td><?php echo $tbl[$i][7];?></td>
            
        
    </tr>
<?php
}
 }
?>
</tbody>
</table>
        
        