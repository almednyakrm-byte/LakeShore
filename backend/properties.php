<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب جميع العقارات
function getProperties() {
    // استعلام لجلب جميع العقارات
    $query = "SELECT * FROM property";
    $result = $conn->query($query);
    $properties = array();
    while ($row = $result->fetch_assoc()) {
        $properties[] = $row;
    }
    return $properties;
}

// دالة جلب عقار محدد
function getProperty($id) {
    // استعلام لجلب عقار محدد
    $query = "SELECT * FROM property WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// دالة إضافة عقار
function addProperty($name, $description, $price) {
    // استعلام لإضافة عقار جديد
    $query = "INSERT INTO property (name, description, price) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $name, $description, $price);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة تحديث عقار
function updateProperty($id, $name, $description, $price) {
    // استعلام لتحديث عقار
    $query = "UPDATE property SET name = ?, description = ?, price = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $name, $description, $price, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة حذف عقار
function deleteProperty($id) {
    // استعلام لحذف عقار
    $query = "DELETE FROM property WHERE id = ?";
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
        $properties = getProperties();
        echo json_encode($properties);
    } elseif (isset($_GET['action']) && $_GET['action'] == 'one' && isset($_GET['id'])) {
        $id = $_GET['id'];
        $property = getProperty($id);
        echo json_encode($property);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        if (addProperty($name, $description, $price)) {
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
        if (updateProperty($id, $name, $description, $price)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = $_GET['id'];
        if (deleteProperty($id)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    }
}
?>