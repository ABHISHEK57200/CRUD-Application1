<?php
class users{
    private $con;
    public function __construct() {
        $this->con = mysqli_connect("localhost", "root", "", "crud_opps");
        if (mysqli_connect_error()) {
            die("Connection failed: " . mysqli_connect_error());
        }
    }
public function addRecord($data) {
// $query = "INSERT INTO users SET name='" . $data['name'] . "', email='" . $data['email'] . "', age='" . $data['age'] . "';";
 $query = "INSERT INTO users (name, email, age, gender) 
                  VALUES ('{$data['name']}', '{$data['email']}', '{$data['age']}', '{$data['gender']}')";
$run_query = mysqli_query($this->con, $query);
if ($run_query) {
    echo "Data inserted successfully";
} else {
    echo "Error inserting data: " . mysqli_error($this->con);
}


}

public function getAllUsers() {
    $query = "SELECT * FROM users";
    $result = mysqli_query($this->con, $query);
    $responseArray=array();
  while($row = mysqli_fetch_assoc($result)) {
       $responseArray[] = $row;
    }
    return $responseArray;
}
public function deleteRecord($id) {
    $query = "DELETE FROM users WHERE id='$id'";
    $run_query = mysqli_query($this->con, $query);
    if ($run_query) {
        // echo "<script>alert('Data deleted successfully')</script>";
        echo "<script>window.open('../list.php', '_self')</script>";
        return true;
    } else {
        echo "Error deleting data: " . mysqli_error($this->con);
    }
}
}
$user = new users();
$records = $user->getAllUsers();
// echo "<pre>";
// print_r($records);
// echo "</pre>";
if(isset($_GET['id'])) {
    $user->deleteRecord($_GET['id']);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1" width="100%">
        <tr>
            <th>
                name
            </th>
            <th>
                email
            </th>
            <th>
                age
            </th>
            <th colspan="2">
                actions
            </th>
        </tr>
        <?php foreach ($records as $record): ?>
        <tr>
            <td><?php echo $record['name']; ?></td>
            <td><?php echo $record['email']; ?></td>
            <td><?php echo $record['age']; ?></td>
            <td><?php echo $record['gender']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $record['id']; ?>">Edit</a></td>
               <td> <a href="delete.php?id=<?php echo $record['id']; ?>">Delete</a>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>