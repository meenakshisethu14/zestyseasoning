<?php
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
include("top.php");
?>
<head>
<script src="maha.js"></script>
<style>
       
input[type=text],textarea,select{
                border: 2px solid;
             border-radius: 4px;
             width: 100%;
           height: 40px;
             
            }
            label{
                color: green;
                font-size: 20px;
            }
            table{
                padding-bottom:1em;
                width: 500px;
                height: 200px;
            }
            .div1 {
    border-radius: 5px;
    background-color: #f2f2f2;
    margin: auto;
   padding: 30px;
    width:50%;
}
input[type=submit] {
    background-color: tomato;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    float: right;
    width:100px;
}

input[type=submit]:hover {
    background-color: #ac2925;
}
 
</style>
</head>

<?php
if(isset($_GET['id']))

{
        $a=$_GET['id']; 
      $sql="select * from tbl_crop where crop_id='$a'";
    $tbl=getDatas($sql);

}
//$sql="select * from customer_reg where email='$user'";

 
    
?>
<br>
<div class="div1">
    <h3 style="position: relative;top:60px;left:190px;">UPDATE </h3>
      
        <form action="" method="post" >
            <table style="position: relative;left:50px;top:80px">
      <div id="err" style="color: red;height: 20px"></div>

              
                <tr>
                    <td>
                        <label>OLD PRICE:</label>
                    </td>
                    <td>
                          <input type="text" name="price" value="<?php echo $tbl[0][5];?>" readonly/>
                      </td>
                </tr>
<tr>
                <td>
    <label>NEW STATUS</label>
    </td>
    <td>
<td>
                          <input type="text" name="new" requiredd="">
    
    
                      </td>
    </td>
                </tr>
              <tr>
               <td>
                
        <input type="submit" value="UPDATE"/>
                        </td>
                        </tr>

            </table>
            
            
        </form>
                                   </div>
        <div class="clearfix"></div>

<?php
        
        
        if(isset($_POST['orderstatus'])){
        
       
        $f=$_POST['orderstatus'];
        $status=$_POST['status'];
        //$g=$_POST['expecteddate'];
            

        
        $sql="update tbl_plant_order set del_status='$status' where order_id='$a'";
        setDatas($sql);
        msgbox("updated");
            nextpage("view_product.php");
        }
        
    ?>


    