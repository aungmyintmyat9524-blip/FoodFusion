<?php 
$host = "localhost";
$username = "root";
$password  ="";

$dbname ="foodfusion";

$connection = mysqli_connect($host,$username,$password ,$dbname);

$sql ="CREATE TABLE rating (
    id INT(11) NOT NULL AUTO_INCREMENT,
    recipe_id INT(11),
    register_id INT(11),
    rating INT(11),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
)";



  if(mysqli_query($connection, $sql)) {
    echo "ratings Table is created!<br>";
} else {
    echo "Table Creation FAILED! <br>" . mysqli_error($connection);
}






?>