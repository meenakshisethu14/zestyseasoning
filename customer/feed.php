<?php
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
include("top.php");
?>
<br>
<br>


<html>
    <head>
        <title>FEEDBACK</title>
    </head>
    <body>
        <form action="" method="post">
        <table>
            
            <tr>
                <td>
                    <label>FEEDBACK</label>
                </td>
                <td>
                    <input type="text" name='tbl_feed'>
                </td>
            </tr>
            <tr>
                <td>
                    
                </td>
                <td>
                    <input type="submit">
                </td>
            </tr>
        
        </table>
        </form>

    </body>
</html>
<br>
<br>

<?php
if(isset($_POST['tbl_feed']))
{
    $fid=$_POST['tbl_feed'];
    $email=$_POST['email'];
    $feedback=$_POST['feedback'];
    $tbl=getDatas($sql);
    $em1=$tbl[0][0];

    $sql="select ifnull(max(fid),0)+1 from tbl_feed";
    $tbl=getDatas($sql);
    $sql="insert into tbl_feed values('$tbl[0][0]','$fid','$user')";
    setDatas($sql);
    
    msgbox('Sucessfully submitted');
    nextpage('top.php');
}
    

?>