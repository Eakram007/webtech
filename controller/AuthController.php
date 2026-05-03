<?php
session_start();

include(__DIR__ . "/../db.php");
include(__DIR__ . "/../model/User.php");

class AuthController {
    private $user;

    public function __construct($conn) {
        $this->user = new User($conn);
    }

    public function register() {
        if (isset($_POST['register'])) {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($username) || empty($password)) {
                echo " Username and password are required!";
                return;
            }

            if ($this->user->register($username, $password)) {
                echo " Registered! <a href='index.php'>Login</a>";
            } else {
                echo " Username already exists or registration failed!";
            }
        }
    }

    public function login() {
        if (isset($_POST['login'])) {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($username) || empty($password)) {
                echo " Username and password are required!";
                return;
            }

            $result = $this->user->getUser($username);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();

                if (password_verify($password, $row['password'])) {
                    $_SESSION['user'] = $username;
                    header("Location: dashboard.php");
                    exit;
                } else {
                    echo " Wrong password!";
                }
            } else {
                echo " User not found!";
            }
        }
    }
}

$auth = new AuthController($conn);
?>