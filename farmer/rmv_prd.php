<?php session_start();
$user=$_SESSION['userid'];
 include_once("../shares/db/mydatabase.inc");?>
<?php include("top.php");?>
<?php
if(isset($_GET['id']))
{
    $id=$_GET['id'];
    $tot=$_GET['tot'];
    $bal=$tot-1;
    if($bal<=0){    
     
    
    $sql="DELETE FROM tbl_tools_order where order_id='$id'";
    setDatas($sql);
        nextpage('view_cart.php');

    }
    else
    {
         $sql="update tbl_tools_order set num='$bal' where order_id='$id'";
            setDatas($sql);
nextpage('view_cart.php');

    }
}
?>