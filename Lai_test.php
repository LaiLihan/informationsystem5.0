
<?php


$db_host = 'localhost';
$db_user_name = 'root';
$db_password = '';
$db_name = 'informationsystem';


$db_link = new mysqli($db_host,$db_user_name,$db_password,$db_name);


if($db_link -> connect_error){
    die($db_link -> connect_error);
}


$db_link -> set_charset('utf8');


?>

