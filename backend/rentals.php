<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب جميع الإيجارات
function getRentals() {
    // استعلام لجلب جميع الإيجارات
    $query = "SELECT * FROM rental";
    $result = $conn->query($query);
    $rentals = array();
    while ($row = $result->fetch_assoc()) {
        $rentals[] = $row;
    }
    return $rentals;
}

// دالة جلب إيجار محدد
function getRental($id) {
    // استعلام لجلب إيجار محدد
    $query = "SELECT * FROM rental WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// دالة إضافة إيجار
function addRental($name, $description, $price) {
    // استعلام لإضافة إيجار جديد
    $query = "INSERT INTO rental (name, description, price) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $name, $description, $price);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة تحديث إيجار
function updateRental($id, $name, $description, $price) {
    // استعلام لتحديث إيجار
    $query = "UPDATE rental SET name = ?, description = ?, price = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $name, $description, $price, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة حذف إيجار
function deleteRental($id) {
    // استعلام لحذف إيجار
    $query = "DELETE FROM rental WHERE id = ?";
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
        $rentals = getRentals();
        echo json_encode($rentals);
    } elseif (isset($_GET['action']) && $_GET['action'] == 'one' && isset($_GET['id'])) {
        $id = $_GET['id'];
        $rental = getRental($id);
        echo json_encode($rental);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        if (addRental($name, $description, $price)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    if (isset($_GET['action']) && $_GET['action'] == 'update' && isset($_GET['id'])) {
        $id = $_GET['id'];
        $name = $_GET['name'];
        $description = $_GET['description'];
        $price = $_GET['price'];
        if (updateRental($id, $name, $description, $price)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = $_GET['id'];
        if (deleteRental($id)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    }
}
?>