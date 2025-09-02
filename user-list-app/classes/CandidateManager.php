<?php
namespace App\Databases;

class Database {
    private static $instance = null;
    private $connection;

    private function __construct() {
        $this->connection = new \mysqli("localhost", "root", " ", "crud_oops");
    }

    public static function getConnection() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->connection;
    }
}

namespace App\Services;


use App\Models\Candidate;

class CandidateManager {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function add(Candidate $candidate) {
        $name = mysqli_real_escape_string($this->conn, $candidate->name);
        $email = mysqli_real_escape_string($this->conn, $candidate->email);
        $age = (int)$candidate->age;
        $gender = mysqli_real_escape_string($this->conn, $candidate->gender);

        $sql = "INSERT INTO `users` (name, email, age, gender) VALUES ('$name', '$email', $age, '$gender')";
        return mysqli_query($this->conn, $sql);
    }

    public function update($id, Candidate $candidate) {
        $name = mysqli_real_escape_string($this->conn, $candidate->name);
        $email = mysqli_real_escape_string($this->conn, $candidate->email);
        $age = (int)$candidate->age;
        $gender = mysqli_real_escape_string($this->conn, $candidate->gender);
        $id = (int)$id;

        $sql = "UPDATE `users` SET name='$name', email='$email', age=$age, gender='$gender' WHERE id=$id";
        return mysqli_query($this->conn, $sql);
    }

    public function delete($id) {
        $id = (int)$id;
        $sql = "DELETE FROM `users` WHERE id=$id";
        return mysqli_query($this->conn, $sql);
    }

    public function getAll() {
        $sql = "SELECT * FROM users";
        $result = mysqli_query($this->conn, $sql);
        $data = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }
}
?>
