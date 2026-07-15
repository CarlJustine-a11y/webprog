<?php
if ($_SERVER["REQUEST_METHOD"]== "POST"){
$name = $_POST["fullname"];
$age = $_POST["age"];
$gender = $_POST["gender"];
$course =$_POST["course"];
$massages =$_POST["message"];

echo "<h2> Student Information</h2>";

echo "name:$name <br>";
echo "age :$age <br>";
echo "gender:$gender <br>";
echo "course: $course <br>";
echo "massages: $massages <br>";

echo "<br>";

echo "hobbies:<br>";
foreach($_POST["hobbies"] as $hobbies){
    echo $hobbies."<br>";}
}
else{
    echo "Nice Try Boi!";
}
?>