<?php
$na = $_POST['fname'];
$a = $_POST['age'];
$con = mysqli_connect("localhost","root","","logindb");
$sql = "INSERT INTO logintb(S_name,S_age) values('$na','$a')";
$ans = mysqli_query($con,$sql);
if($ans)
{
    print "<center><h1 style='color:red;
    margin-top: 200px;
    border:5px solid black;
    width:400px;
    padding:10px;
    border-radius:40px'
    >
    Data Added Successfully
    </h1></center>";
}se{ 
el
    echo "Data Not Submitted";
}
?> 





