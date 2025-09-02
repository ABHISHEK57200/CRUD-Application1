<?php
namespace database;

class Database {

public $con;
public function __construct() {
    // $this->con = mysqli_connect("localhost",
$this->con=mysqli_connect("localhost","root","","crud_opps");
if($this->con) {
    echo "";
}else {
    die("Connection failed: " . mysqli_connect_error($this->con));
}
// $obj = new Database();
}

}
?>


