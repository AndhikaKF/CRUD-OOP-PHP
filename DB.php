<?php
include("DB.php");

    class User extends DB {

        public function getAll()
        {
            return $this->connect()->query("SELECT * FROM users")->fetch_all(MYSQLI_ASSOC);
        }

        public function getById($id)
        {
            return $this->connect()->query("SELECT * FROM users WHERE Id='$id'")->fetch_assoc();
        }

        public function create($fullname, $username, $password, $birthdate){
            return $this->connect()->query("INSERT INTO users (Full_Name, Username, Password, Birth_Date) VALUES ('$fullname', '$username', '$password', '$birthdate')");
        }

        public function update($id, $fullname, $username, $password, $birthdate){
            return $this->connect()->query("UPDATE users SET Full_Name = '$fullname', Username = '$username', Password = '$password', Birth_Date = '$birthdate' WHERE Id='$id'");
        }

        public function delete($id){
            return $this->connect()->query("DELETE FROM users WHERE Id='$id'");
        }
    }
?>
