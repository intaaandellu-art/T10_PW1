<?php
class Auth {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function login($username, $password) {
        $query = "SELECT * FROM users WHERE username = :username LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Pembuatan Session
            $_SESSION['username'] = $user['username'];
            $_SESSION['level'] = $user['level'];

            // Redirection berdasarkan level
            if ($user['level'] == 0) {
                header("Location: halaman_a.php");
            } else {
                header("Location: halaman_b.php");
            }
            exit;
        } else {
            return "Username atau Password salah!";
        }
    }

    public function checkLogin() {
        if (!isset($_SESSION['username'])) {
            header("Location: login.php");
            exit;
        }
    }
}
?>