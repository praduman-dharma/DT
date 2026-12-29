<?php
    class Database{
        private $connection;

        function __construct()
        {
            $this->connect_db();
        }

        public function connect_db(){
            $this->connection = mysqli_connect('localhost','root','','new_db');
            if(mysqli_connect_error()){
                die("Database Connection Failed" . mysqli_connect_error() . mysqli_connect_errno());
            }
            // echo "Connection Successfully<hr>";
        }

        public function create($fname,$lname,$email,$gender,$age){
            $stmt = mysqli_prepare($this->connection, "INSERT INTO `crud` (firstname, lastname, email, gender, age) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssssi", $fname, $lname, $email, $gender, $age);
            $res = mysqli_stmt_execute($stmt);
            if($res){
                 return true;
            }else{
                return false;
            }
        }

        public function read($id=null){
            if($id){
                $stmt = mysqli_prepare($this->connection, "SELECT * FROM `crud` WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
                return mysqli_stmt_get_result($stmt);
            }
            return mysqli_query($this->connection, "SELECT * FROM `crud`");
        }

        public function update($fname,$lname,$email,$gender,$age, $id){
            $stmt = mysqli_prepare($this->connection, "UPDATE `crud` SET firstname=?, lastname=?, email=?, gender=?, age=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssssii", $fname, $lname, $email, $gender, $age, $id);
            return mysqli_stmt_execute($stmt);
        }

        // Only needed when a value is placed directly inside an SQL string.
        // The methods above use prepared statements, so they do not need it.
        public function sanitize($var){
            $return = mysqli_real_escape_string($this->connection, $var);
            return $return;
        }

        public function delete($id){
            $stmt = mysqli_prepare($this->connection, "DELETE FROM `crud` WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            $res = mysqli_stmt_execute($stmt);
            if($res){
                return true;
            } else {
                return false;
            }
        }

    }

    $database = new Database();
?>