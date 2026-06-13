<?php 
include("../shares/db/mydatabase.inc");
include("top.php");
    ?>


<br><br>

<html>
    <head>
        <title> ADD NEWS</title>    
    </head>
    <body>
        <center>
        <h2>ADD NEWS</h2>
        <form action="" method="post" enctype="multipart/form-data">
        <table>
            <tr>
                <td>
                    <label>NAME</label>
                </td>
                <td>
                    <input type="text"  name="name">
                </td>
            </tr>
            
            
            <tr>
                <td>
                    <label>DESCRIPTION</label>
                </td>
                <td>
                    <textarea name="description"></textarea>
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
        </center>
            </body>

</html>
     

<?php
if(isset($_POST['name']))
{
    $name=$_POST['name'];
    $description=$_POST['description'];
    
    

    $sql="select ifnull(max(nid),0)+1 from tbl_news";
    $tbl=getDatas($sql);
    $sql="insert into tbl_news values('$tbl[0][0]','$name','$description')";
    setDatas($sql);
    
    msgbox('Sucessfully Added');
   
}
    

?>