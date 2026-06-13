<?php
include_once("../shares/db/mydatabase.inc");
include("top.php");
?>
<?php
$sql="select * from tbl_feed";
$tbl=getDatas($sql);
if($tbl==null)
{
  echo"NO FEEDBACK!!!";
}
else
 {
    
 
?>
<table>
    <thead>
        <tr>
            <th>FEEDBACK</th>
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
        <td>
            <td><?php echo $tbl[$i][1];?></td>
            <td><?php echo $tbl[$i][2];?></td>
        
    </tr>
<?php
}
 }
?>
</tbody>
</table>