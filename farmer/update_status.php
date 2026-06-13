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
      $sql="select * from tbl_crop_order where order_id='$a'";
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
                        <label>OLD STATUS:</label>
                    </td>
                    <td>
                          <input type="text" name="orderstatus" value="<?php echo $tbl[0][8];?>" readonly/>
                      </td>
                </tr>
<tr>
                <td>
    <label>NEW STATUS</label>
    </td>
    <td>
    <select name="status">
        <option value="processing">processing</option>
        <option value="Shipped">Shipped</option>
        <option value="Deliverd">Deliverd</option>
        </select>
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
            

        
        $sql="update tbl_crop_order set del_status='$status' where order_id='$a'";
        setDatas($sql);
        msgbox("updated");
            nextpage("view_product.php");
        }
        
    ?>


    <!-- Bootstrap Core JavaScript -->
<script src="../temp/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $(".dropdown").hover(            
        function() {
            $('.dropdown-menu', this).stop( true, true ).slideDown("fast");
            $(this).toggleClass('open');        
        },
        function() {
            $('.dropdown-menu', this).stop( true, true ).slideUp("fast");
            $(this).toggleClass('open');       
        }
    );
});
</script>
<!-- here stars scrolling icon -->
  <script type="text/javascript">
    $(document).ready(function() {
      /*
        var defaults = {
        containerID: 'toTop', // fading element id
        containerHoverID: 'toTopHover', // fading element hover id
        scrollSpeed: 1200,
        easingType: 'linear' 
        };
      */
                
      $().UItoTop({ easingType: 'easeOutQuart' });
                
      });
  </script>
<!-- //here ends scrolling icon -->
<script src="../temp/js/minicart.js"></script>
<script>
    paypal.minicart.render();

    paypal.minicart.cart.on('checkout', function (evt) {
      var items = this.items(),
        len = items.length,
        total = 0,
        i;

      // Count the number of each item in the cart
      for (i = 0; i < len; i++) {
        total += items[i].get('quantity');
      }

      if (total < 3) {
        alert('The minimum order quantity is 3. Please add more to your shopping cart before checking out');
        evt.preventDefault();
      }
    });

  </script>q
</body>
</html>