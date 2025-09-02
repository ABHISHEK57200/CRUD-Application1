<?php
namespace App\Models;// This namespace is used to organize the Candidate class

class Candidate {
    public $name, $email, $age, $gender;

    public function __construct($name, $email, $age, $gender) {
        $this->name = $name;
        $this->email = $email;
        $this->age = $age;
        $this->gender = $gender;
    }
}
?>