<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

class DB_Handler {
    
    public $dbconn;

    function __construct() {   
        $this->connect();
        $this->init_table();
    }

    private function connect() {
        try {
            $this->dbconn = new PDO('pgsql:host=localhost;port=5432;dbname=shizdb', 'postgres', '');
            $this->dbconn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            error_log("Ошибка подключения: " . $e->getMessage());
            die("Ошибка подключения к базе данных");
        }
    }

    private function init_table(){
        try{
            $this->dbconn->exec("CREATE TABLE IF NOT EXISTS users (
            user_id SERIAL PRIMARY KEY,
            user_name VARCHAR(40) NOT NULL,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100) NOT NULL)"
            );

            $this->dbconn->exec("CREATE TABLE IF NOT EXISTS messages (
            id_message SERIAL PRIMARY KEY,
            user_id INT NOT NULL REFERENCES users(user_id) ON DELETE CASCADE,
            message_text TEXT)"
            );
        }catch(PDOException $e){
            error_log("Ошибка при создании таблиц" . $e->getMessage());
        }
    }

    function validate_username($user_name) {
        try {
            $query = 'SELECT * FROM users WHERE user_name = :user_name';
            $stmt = $this->dbconn->prepare($query);
            $stmt->bindParam(':user_name', $user_name);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        } catch (PDOException $e) {
            error_log("Ошибка: " . $e->getMessage());
        }
    }

    function add_user($user_name, $password, $email) {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $query = 'INSERT INTO users (user_name, password, email) VALUES (:user_name, :password, :email)';
            $stmt = $this->dbconn->prepare($query);

            $stmt->bindParam(':user_name', $user_name);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':email', $email);

            $stmt->execute();
        } catch (PDOException $e) {
            error_log("Ошибка: " . $e->getMessage());
        }
    }

    function check_user($user_name, $password){
    try {
        $user = $this->validate_username($user_name);

        if ($user) {                
            if (password_verify($password, $user['password'])) {                
                return $user['user_id']; 
            } else {
                return false;
            }
        } else {
            return false;
        }
    } catch (PDOException $e) {
        error_log("Ошибка: " . $e->getMessage());
        return false;
    }
}
    
    function __destruct() {
    }
}
?>