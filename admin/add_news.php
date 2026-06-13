<?php include("top.php");
include_once("../shares/db/mydatabase.inc");
?>
<html>
<head>
    <head>    
 <style>  
     table{
         width: 800px;
         height: 300px;
     }
     input[type=text],input[type=email],input[type=date] ,input[type=password],select{
    width: 100%;
    font: 5px;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 4px;
    resize: vertical;
    left:500px;
     }
     textarea{
    width: 100%;
    font: 5px;
         height: 150px;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 4px;
    resize: vertical;
    left:500px;
     }
     th{
         color:#5ebebd;
         background-color:#1d536c;
     }
         label
         {
             color:#2e7588;
             font-size:20px;
         }
     input[type=submit] ,input[type=reset]{
    background-color: #061c36;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 2px;
    cursor: pointer;
    float: right;
     }
     input[type=submit]:hover,input[type=reset]:hover{
         background-color: cyan;
     }
    </style>   


</head>
<body>
   
    <br><br><br>
    <center>
        <h1> NEWS UPDATES  </h1>
<form action=" " method="post">
    <table>
        <tr>
            <td><label> TOPIC:</label></td>
            <td>
              <input type="text" name="topic"  required/>
            </td>
        </tr>
        <tr>
            <td><label>DESCRIPTION :</label></td>
            <td> <textarea name="des"></textarea>
    
            </td>
        </tr>
          <tr>
            <td><label> FOR WHOM:</label></td>
            <td>
               <select name="type">
                <option value="farmer">FARMER</option>
                <option value="seller">SELLER</option>
             
                </select>
            </td>
        </tr>
        <tr>
            <td><label> DATE:</label></td>
            <td>
              <input type="date" name="date"  required/>
            </td>
        </tr>
        <tr>
            <td><input type="submit" value="SAVE"> </td>
    <td><input type="reset" value="cancel"> </td>
    </tr>
    </table>
    </form>
    </center>
    </body>

      
<?php
if(isset($_POST['topic'])){
    $topic=$_POST['topic'];
    $des=$_POST['des'];
    $date=$_POST['date'];
    $type=$_POST['type'];
  
  
           $sql="select ifnull(max(news_id),0)+1 from  tbl_news";
             $tbl=getDatas($sql);
            $id=$tbl[0][0];
            
            $sql="INSERT INTO `tbl_news`(`news_id`, `topic`, `description`, `date`,`type`) VALUES('$id','$topic','$des','$date','$type') ";
            setDatas($sql);
          
            msgbox("Success ...");
            nextpage("view_news.php");
        
    }
    

    


?>      