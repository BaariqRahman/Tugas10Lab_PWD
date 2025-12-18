<?php
require_once "../Config/Database.php";
session_start();

class Auth{
    private $db;

    public function __construct() {
        $this->db =new Database();
    }

    public function login($username, $password){
        $password = md5($password);

        $query = "SELECT * FROM user
                 WHERE username='$username' AND password ='$password'";
        $result = $this->db->conn->query($query);

        if($result->num_rows > 0){
            $data = $result->fetch_assoc();

            $_SESSION['username'] = $data['username'];
            $_SESSION['level'] = $data['level'];

            if($data['level'] == 0) {
                header("location: admin.php");
            }else{
                echo "login gagal";
            }
        }
    }
}
?>