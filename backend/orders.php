<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب جميع الطلبات
function getOrders() {
    // استعلام لجلب جميع الطلبات
    $query = "SELECT * FROM booking";
    $result = $conn->query($query);
    $orders = array();
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    return $orders;
}

// دالة جلب طلب محدد
function getOrder($id) {
    // استعلام لجلب طلب محدد
    $query = "SELECT * FROM booking WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// دالة إضافة طلب
function addOrder($user_id, $property_id, $rental_id, $date) {
    // استعلام لإضافة طلب جديد
    $query = "INSERT INTO booking (user_id, property_id, rental_id, date) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iiis", $user_id, $property_id, $rental_id, $date);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة تحديث طلب
function updateOrder($id, $user_id, $property_id, $rental_id, $date) {
    // استعلام لتحديث طلب
    $query = "UPDATE booking SET user_id = ?, property_id = ?, rental_id = ?, date = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iiiis", $user_id, $property_id, $rental_id, $date, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة حذف طلب
function deleteOrder($id) {
    // استعلام لحذف طلب
    $query = "DELETE FROM booking WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'all') {
        $orders = getOrders();
        echo json_encode($orders);
    } elseif (isset($_GET['action']) && $_GET['action'] == 'one' && isset($_GET['id'])) {
        $id = $_GET['id'];
        $order = getOrder($id);
        echo json_encode($order);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $user_id = $_POST['user_id'];
        $property_id = $_POST['property_id'];
        $rental_id = $_POST['rental_id'];
        $date = $_POST['date'];
        if (addOrder($user_id, $property_id, $rental_id, $date)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    if (isset($_GET['action']) && $_GET['action'] == 'update' && isset($_GET['id'])) {
        $id = $_GET['id'];
        $user_id = $_GET['user_id'];
        $property_id = $_GET['property_id'];
        $rental_id = $_GET['rental_id'];
        $date = $_GET['date'];
        if (updateOrder($id, $user_id, $property_id, $rental_id, $date)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = $_GET['id'];
        if (deleteOrder($id)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    }
}
?>