<?php include_once("../shares/db/mydatabase.inc");
include_once("top.php");
  ?>
 <head>
<style>
 table{
                   border: 2px solid #111;
                   border-radius: 1em;
                   width: 80%;
                   margin-left:0px;
                   
               }
               th {
    background: rgba(0, 0, 0, 0.7); /* Black background with 0.5 opacity */
    color: #d4c9b4;
    height: 40px;
    width:70px;
}
tr{
   
    height: 30px;
    border-bottom: 1px solid #ddd;
}
    th
    {
         text-align: center;
        background-color: #042d29;
    }
    td{
        text-align: center;
    }
    .aa:link, .aa:visited {
  background-color: #042d29;
  color: #d4c9b4;
  padding: 10px 14px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
}
    td{
        background: rgba(0, 0, 0, 0.7); /* Black background with 0.5 opacity */
        background-color:#042d29;
        color:#d4c9b4;
        }
    td:hover{
        background-color: #928079;
        color: #b7bc56;
    }
    
   body{
        background:url(../img/L6.jpg) no-repeat top fixed ;
        background-size:cover;
        height: 1000px;
        
    }
.aa:hover, .aa:active {
  background-color:#741102;
}
    </style>
 </head>
	<!--user--->
<body>

   
    <?php
    $sql="select * from tbl_news where type='farmer'";
					$tbl=getDatas($sql);
    if( $tbl[0][0]==''){
        echo  " <h1 style='position:relative;color:#042d29;left:200px;top:350px;'>NO NEWS UPDATION  !!!! </h1>";
    }else{
    ?>
     <center>
    <h1 style="position:relative;left:80px;top:130px;">
        <font color="#741102"> <mark>NEWS INFORMATION</mark></font>
        </h1>
    </center>
				<table border="1" style="position:relative;width:1400px;left:80px;top:160px;">

					<thead>
						<tr>
							
                           
                            <th>TOPIC</th>
                             <th>DESCRIPTION</th>
                          
                          <th>DATE</th>  
                        
                           
				       </tr>
					</thead>
					<?php
					
					for($i=0;$i<count($tbl);$i++)
					{
						for($j=0;$j<count($tbl[$i]);$j++)
						{
						}
                       
					?>
					<tbody><tr >
                      
                        <td><?php echo $tbl[$i][1];?></td>
                        <td><?php echo $tbl[$i][2];?></td>
                        <td><?php echo $tbl[$i][3];?></td>
                      
                      
                     
                        
                        <?php 
					}
    }
    
					?>
					</tbody>
				
				</table>
</body>
	<!--user-->
<?php
if(isset($_GET['id'])){
    $d=$_GET['id'];
    //$em=$_GET['em'];
    
    $sql="delete from tbl_news where news_id='$d'";
    setDatas($sql);
      
    nextpage("view_news.php");
    
}

?>
