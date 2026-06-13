<?php 
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");?>
<?php include("top.php");?>
<head>
<style>
        body{
        background:url(../common/bg1.jpg) no-repeat top fixed ;
        background-size:cover;
        height: 1100px;
        
    }
input,textarea,select{
                border: 2px solid;
             border-radius: 6px;
             width:100px;
    height: 50px;
           
             font-size: 10px;
    font-family:cursive;
            }
    
            label{
                color: green;
                font-size: 10px;
                font-family:sans-serif;
            }
            table{
                padding-bottom:1em;
               
            }
            .div1 {
    border-radius: 5px;
    background-color: #f2f2f2;
    margin: auto;
   padding: 30px;
    width:10%;
                font-family: inherit;
}
input[type=submit] {
    background-color: tomato;
    color: white;
  
    border: none;
    border-radius: 4px;
    cursor: pointer;
    float: right;
    width:100px;
    font-size: 14px;
}

input[type=submit]:hover {
    background-color: #ac2925;
}
    </style>

	<!-- banner -->
	<!-- more -->
		
<?php
	 if(isset($_GET['id']))
	 {
	
		$a=$_GET['id'];
		
		
			
		$sql="select * from tbl_plant where plant_id='$a'";
		$tbl=getDatas($sql);

	
	
	?>
	<div style="position:relative;left:300px;top:250px;">
<div class="agileinfo_single">
<div style="position:relative;left:60px;top:-110px">
<font color="green">
<?php
				echo "<h1>". $tbl[0][2]."</h1>";
				?></font>
				</div>
				<div class="col-md-4 agileinfo_single_left" style="position:relative;left:50px;top:-100px;">
				<?php
					echo "<img  src='".$tbl[0][7]."'  style='position:relative;width:250px;height:200px;'>";
					?>
				</div>
				<div class="col-md-8 agileinfo_single_right" style="position:relative;top:-80px;left:50px">
					
					<div class="w3agile_description">
						<h3><font color="green"font size="5" >Name:</font></h3><?php
						echo "<h4>".$tbl[0][2]."</h4>";
							?>
					</div>
                    
					<br>
					<div class="w3agile_description">
						<h3><font color="green"font size="5" >Category:</font></h3><?php
						echo "<h4>".$tbl[0][3]."</h4>";
							?>
					</div>
                    <br>
                    <div class="w3agile_description" style="position:relative;width:700px;">
						<h3><font color="green"font size="5" >Description:</font></h3>
                        <p><?php
         echo $tbl[0][4];?></p> 
							
					</div>
					<br>
					

<br>
                       
						<div class="w3agile_description">
                            <h3><font color="green" font size="5" font-family= "Times New Roman">Price:</font> </h3><?php
						echo "<h4>".$tbl[0][5]."</h4>";
							?>
                           
						<br>
                           <form action="cart.php" method="post">
                        <div class="snipcart-item block">
						<div class="snipcart-thumb agileinfo_single_right_snipcart">
												<h3><font color="green"font size="5" >Quantity:</font></h3>

                            <input type="number"  name="no" min="1" value="1"/>
                            <input type="text" hidden="" name="id" value="<?php echo $a; ?>"/>
						</div>

						<br>
                            <div class="aa" style="position:relative;top:-15px;right:760px;" >
                                <b>
                        <input type="submit"  name="submit" value="ADD TO CART" class="button" />
                                    </b>
                                </div>
					</div>
                             </form>             
                    
                    
                   
                                </div>
					</div>
                            
						
					</div>
				</div>
				<div class="clearfix"> </div>
			</div>
		</div>
	 <?php  }?>
		<div class="clearfix"></div>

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

	</script>
        </div>
    </div>
</head>
