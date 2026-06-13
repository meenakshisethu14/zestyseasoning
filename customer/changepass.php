<?php
include("top.php");
?>
<br>
<br>


<html>
    <head>
        <title>FEEDBACK AND SUPPORT </title>
    </head>
    <body>
        <table>
            <h2>CHANGE PASSWORD</h2>
            
            <tr>
                <td>
                    <label>NEW PASSWORD</label>
                </td>
                <td>
                    <input type="password" name="npassword">
                </td>
            </tr>
            <tr>
                <td>
                     <label>CONFIRM PASSWORD</label>
                </td>
                <td>
                    <input type="password" name="chpassword">
                </td>
            </tr>
                
            <tr>
                
                <td>
                    <input type="submit">
                </td>
            </tr>
        
        </table>
    </body>
</html>
<br>
<br>
<?php
include("../common/footer.php");
?>