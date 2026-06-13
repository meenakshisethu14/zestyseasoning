<?php
session_start();
$user=$_SESSION['userid'];
include("../shares/db/mydatabase.inc");
 include("top.php");
?><head>
<style>
.card{
 box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 10);  width: 800px;
  margin: auto;
        height: 550px;
 background-color:#042d29;
  font-family: arial;
    }
    
    label{
        color: #d4c9b4;
        text-transform: uppercase;
    }
    td{
       font-style: italic;
        color: #d4c9b4;
        text-transform: uppercase;
    }
    table{
        
        width: 600px;
        height: 300px;
        border: none ;
    }
</style>
 </head>
<div style="position:relative;top:100px;">

<?php
$sql="select * from tbl_farmer where email='$user'";
$tbl=getDatas($sql);

?>

<div class="card">
         <div style="position:relative;top:100px;left:200px;"> 
    <h3><font color="white">MY PROFILE</font> </h3>
      
        <form action="" method="post" >
          
            <table cellspacing="5" cellpadding="5" style="position:relative;top:50px;"> 
                <tr>
                    <td>
                        <label><i> NAME:</i></label>
                    </td>
                    <td>
                        <b>  <?php echo $tbl[0][1];?></b>
                      </td>
                </tr>
          
           <tr><td></td></tr>                       
                 
                
               <tr>
                    <td>
                        <label> <i>EMAIL:</i></label>
                    </td>
                    <td>
                        <b>   <?php echo $tbl[0][9];?></b>
                      </td>
                </tr>
               
                <tr><td></td><td></td></tr>
                 <tr>
                    <td>
                        <label><i>MOBILE NUMBER:</i></label>
                    </td>
                    <td>
                        <b>   <?php echo $tbl[0][6];?></b>
                      </td>
                </tr> <tr><td></td></tr>
        
                
                 <tr><td></td><td></td></tr>
                 <tr>
                    <td>
                        <label><i> DISTRICT:</i></label>
                    </td>
                    <td>
                        <b> <?php echo $tbl[0][4];?></b>
                      </td>
                </tr>
             
            </table>    
        </form>
                                   </div>
        <div class="clearfix"></div>
    
    



























