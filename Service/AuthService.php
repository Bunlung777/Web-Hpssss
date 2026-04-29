<?php

require_once "../Config/DB.php";

class AuthService {
 
public function register($username,$password){

    global $conn;

    $check = $conn->prepare(
        "SELECT id FROM user WHERE username = :username"
    );

    $check->execute([
        "username"=>$username
    ]);

    $user = $check->fetch(PDO::FETCH_ASSOC);

    if($user){
        return false;
    }else{
    $stmt = $conn->prepare(
        "INSERT INTO user(username,password) VALUES(:username,:password)"
    );

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt->execute([
        "username"=>$username,
        "password"=>$hash
    ]);

    return true ;
    }

}
        public function login($username,$password){

            global $conn;

            $stmt = $conn->prepare(
                "SELECT * FROM user WHERE username = :username"
            );

            $stmt->execute([
                "username"=>$username
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if($user && password_verify($password,$user['password'])){
                return $user;
            }

            return false;
        }
}
?>