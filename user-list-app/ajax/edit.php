

<?php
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
} else {
    echo "Error inserting data: " . mysqli_error($this->con);
}


}
public function getFormData($id) {
    $query = "SELECT * FROM users WHERE id='$id'";
    $result = mysqli_query($this->con, $query);
    if ($result) {
        return mysqli_fetch_array($result);
    } else {
        echo "Error fetching data: " . mysqli_error($this->con);
        return null;
    }
}
public function updateRecord($data, $id) {
    $query = "UPDATE users SET name='" . $data['name'] . "', email='" . $data['email'] . "', age='" . $data['age'] . "', gender='" . $data['gender'] . "' WHERE id='$id'";
    $run_query = mysqli_query($this->con, $query);
    if ($run_query) {
        echo "<script>alert('Data updated successfully')</script>";
        return true;
    } else {
        echo "Error updating data: ";
        return false;
    }
}
}
$db = new Database();
$user = new users($db);
if(isset($_GET['id'])) {
    echo "yes";
    // $user->addRecord($_POST);
    $userData = $user->getFormData($_GET['id']);
}


if (isset($_POST['update'])) {
    $updatedData=$user->updateRecord($_POST, $_GET['id']);
    if ($updatedData) {
        echo "<script>window.open('../list.php', '_self')</script>";
    }
    else {
        echo "Error updating data: " ;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       .form {
    width: 350px;
    margin: 20px auto;
    padding: 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background: #f9f9f9;
}
.form input, .form select {
    width: 100%;
    padding: 8px;
    margin: 8px 0;
    border: 1px solid #aaa;
    border-radius: 4px;
}
.form input[type="submit"] {
    background: #007bff;
    color: white;
    cursor: pointer;
    border: none;
}
.form input[type="submit"]:hover {
    background: #0056b3;
}
    </style>
</head>
<body>
    <div  class="form">
    <form action="" method="post">
        <input type="text" name="name" placeholder="Enter your name" value="<?php echo $userData['name']; ?>" required><br><br>
        <input type="email" name="email" placeholder="Enter your email" value="<?php echo $userData['email']; ?>" required><br><br>
        <input type="number" name="age" placeholder="Enter your age" value="<?php echo $userData['age']; ?>" required><br><br>
        <select name="gender" id="gender" required>
            <option value="">Select Gender</option>
            <option value="male" <?php echo ($userData['gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
            <option value="female" <?php echo ($userData['gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
            <option value="other" <?php echo ($userData['gender'] == 'other') ? 'selected' : ''; ?>>Other</option>
        </select><br><br>
        <input type="submit" name="update" value="update">
    </form>
    </div>
</body>
</html>