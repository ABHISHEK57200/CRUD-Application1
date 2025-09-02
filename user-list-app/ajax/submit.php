
<?php
// include '../classes/Databases.php';
require '../classes/Databases.php';
use database\Database;

class users{
 
    private $con;
    public function __construct(Database $db) {
        $this->con = $db->con;
       
    }
public function addRecord($data) {
// $query = "INSERT INTO users SET name='" . $data['name'] . "', email='" . $data['email'] . "', age='" . $data['age'] . "', gender='" . $data['gender'] . "'";
 $query = "INSERT INTO users (name, email, age, gender) 
                  VALUES ('{$data['name']}', '{$data['email']}', '{$data['age']}', '{$data['gender']}')";

$run_query = mysqli_query($this->con, $query);

if ($run_query) {
    echo "<script>alert('Data inserted successfully')</script>";
    echo "<script>window.open('../list.php', '_self')</script>";
} else {
    echo "Error inserting data: " . mysqli_error($this->con);
}


}
}
$db=new Database();
$user = new users($db);

if (isset($_POST['submit'])) {
    $user->addRecord($_POST);
}

?>

