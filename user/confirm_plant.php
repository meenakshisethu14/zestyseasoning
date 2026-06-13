<?php  session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");?>
<?php include("top.php");?>
<head>
<style>
        
input,textarea,select{
                border: 2px solid;
             border-radius: 4px;
             width: 100%;
           
             
            }
            label{
                color: green;
                font-size: 20px;
            }
            table{
                padding-bottom:1em;
                width: 500px;
                height: 400px;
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

 body{
        background:url(../common/bg1.jpg) no-repeat top fixed ;
        background-size:cover;
        height: 1100px;
        
    }
    </style>
</head>
	
		<!---feedback-->
			<?php
		if(isset($_GET['tot'])){
			$tot=$_GET['tot'];
			echo $a;
			$no=$_GET['no'];
			echo $b;
			
			//$m=$_GET['m'];
		}
?>
<?php
$sql="select name from tbl_user where email='$user'";
$tbl=getDatas($sql);
$ret_name=$tbl[0][0];
?>
    <body>
		<div class="w3_login">
            
    <center><h3 style="position: relative;top:125px;left:40px;">CONFIRM ORDER </h3></center>
            <div style="position:relative;top:150px;">
    	<div class="div1"  style="position: relative;top:10px;">
        <form action="buy_plant.php" method="post">
           
            <table style="position: relative;left:10px;top:5px">
                <tr>
                    <td>
                        <label>  Name</label>
                    </td>
                    <td>
                        <input type="text" name="name" value="<?php echo $ret_name;?>" readonly="">
                      </td>
                </tr>
           <tr><td></td></tr>
                 
                
               
               <tr>
                    <td>
                        <label>  Quantity</label>
                    </td>
                    <td>
                        <input type="text" name="quantity" value="<?php echo $no; ?>" required=""/>
                      </td>
                </tr>
           <tr><td></td></tr>
		   <tr>
                    <td>
                        <label>  Price</label>
                    </td>
                    <td>
                        <input type="text" name="price" value="<?php echo $tot;?>" readonly="">
                      </td>
                </tr>
                 <tr><td></td></tr>
		   <tr>
                    <td>
                        <label>  Delivery Address</label>
                    </td>
                    <td>
                        <textarea name="address"></textarea>
                      </td>
                </tr>
           <tr><td></td></tr>
		   
		    <tr>
                    <td>
                        <label> Payment Type</label>
                    </td>
                    <td>
                        <input type="radio" name="radio" value="cod" checked>Cash On Delivery</td><td>
						<input type="radio" name="radio" value="credit">Credit/Debit
                      </td>
                </tr>
           <tr><td></td></tr>
         
               
				<tr><td></td><td><input type="submit" value="CONFIRM"></td></tr>
            </table>
            
            
        </form></div>
                                   </div>
								   
        <div class="clearfix"></div>

	
		<!---feedback-->