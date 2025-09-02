<?php
require 'classes/Databases.php';

use database\Database;
class users
{
  // private $con;
  // public function __construct()
  // {
  //   $this->con = mysqli_connect("localhost", "root", "", "crud_opps");
  //   if (mysqli_connect_error()) {
  //     die("Connection failed: " . mysqli_connect_error());
  //   }
  // }
  private $con;

    // Accept Database object in constructor
    public function __construct(Database $db) {
        $this->con = $db->con;
    }
  public function addRecord($data)
  {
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

  public function getAllUsers()
  {
    $query = "SELECT * FROM users";
    $result = mysqli_query($this->con, $query);
    $responseArray = array();
    while ($row = mysqli_fetch_assoc($result)) {
      $responseArray[] = $row;
    }
    return $responseArray;
  }
}
// $obj = new database\Database();
$db = new Database();
$user = new users($db);
$records = $user->getAllUsers();

// echo "<pre>";
// print_r($records);
// echo "</pre>";

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
    table {
      border-collapse: collapse;
      width: 100%;
      margin-top: 20px;
      font-family: Arial, sans-serif;
      font-size: 14px;
      background: #fff;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      overflow: hidden;
    }

    th,
    td {
      padding: 12px 15px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #007bff;
      color: white;
      font-weight: bold;
      text-transform: uppercase;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    a {
      text-decoration: none;
      color: #007bff;
      font-weight: bold;
      padding: 6px 10px;
      border-radius: 6px;
      transition: 0.3s;
    }

    a:hover {
      background-color: #007bff;
      color: white;
    }


    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #007bff;
      padding: 12px 20px;
      font-family: Arial, sans-serif;
    }

    .logo {
      font-size: 20px;
      font-weight: bold;
      color: #fff;
    }

    .nav-links {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
    }

    .nav-links li {
      margin-left: 20px;
    }

    .nav-links a {
      text-decoration: none;
      color: #fff;
      font-weight: 500;
      padding: 8px 12px;
      border-radius: 6px;
      transition: background 0.3s;
    }

    .nav-links a:hover {
      background: #0056b3;
    }
  </style>
</head>

<body>
  <nav class="navbar">
    <div class="logo">CRUD App</div>
    <ul class="nav-links">
      <li><a href="index.html">Home</a></li>
      <li><a href="list.php">View Users</a></li>
      <li><a href="index.html">Add User</a></li>
      <li><a href="about.php">About</a></li>
    </ul>
  </nav>

  <h1 style="text-align: center;">User List</h1>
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
      <th>
        gender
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
          <a href="./ajax/edit.php?id=<?php echo $record['id']; ?>">Edit</a>
        </td>
        <td> <a href="./ajax/delete.php?id=<?php echo $record['id']; ?>">Delete</a>
      </tr>
    <?php endforeach; ?>
  </table>
</body>

</html>