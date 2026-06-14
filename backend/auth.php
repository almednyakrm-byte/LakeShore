<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة تسجيل دخول
function login($username, $password) {
    // استعلام للتحقق من وجود المستخدم
    $query = "SELECT * FROM user WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        // إنشاء جلسة
        session_start();
        $_SESSION['username'] = $username;
        return true;
    } else {
        return false;
    }
}

// دالة تسجيل مستخدم
function register($username, $password, $email) {
    // استعلام لإضافة مستخدم جديد
    $query = "INSERT INTO user (username, password, email) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $username, $password, $email);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة تسجيل خروج
function logout() {
    // إنهاء الجلسة
    session_destroy();
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        if (login($username, $password)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        if (register($username, $password, $email)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'logout') {
        logout();
        echo json_encode(array('status' => 'success'));
    }
}
?>