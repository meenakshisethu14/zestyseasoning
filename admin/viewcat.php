<?php
include_once("../shares/db/mydatabase.inc");
include("top.php");
?>
<?php
$sql="select * from tbl_cat";
$tbl=getDatas($sql);
if($tbl==null)
{
  echo"Spice not added";
}
else
 {
    
 
?>
<center>
<table>
    <thead>
        <tr>
        <th>NAME</th>
            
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
            
    </tr>
<?php
}
 }
?>
</tbody>
</table>
</center>