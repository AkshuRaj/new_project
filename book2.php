<html>
<style>
body
{
background-color:lightpink;
}
</style>
<body bg color=lightpink>
</body>
<form name="b2form" method='GET'>
GENRE<input type=text name="gen">
AUTHOR<input type=text name="aut">
<input type=submit name="mysubmit" action=book3.php>
</form>

<?php
if(isset($_GET['mysubmit']))
{
 $name=$_GET['aut'];
 $age=$_GET['gen'];
}
$con=mysqli_connect("localhost","root","my_root_aksh_04","book");
 
 $sql= "select * from store(title,author,genre,pub_date,price) values('$regg','$name','$age','$city','$address')";

 if(mysqli_query($con,$sql))
{
 echo "connected";
}


?>
</html>