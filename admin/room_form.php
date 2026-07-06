<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Fetch all hotels for dropdown
$stmt = $conn->query("SELECT id, name FROM hotels ORDER BY name ASC");
$hotel_options = $stmt->fetchAll();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $id > 0;
$room = ['hotel_id' => '', 'room_name' => '', 'price' => '', 'capacity' => '2', 'image' => ''];

if ($is_edit) {
    $stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ?");
    $stmt->execute([$id]);
    $room = $stmt->fetch();
    if (!$room) {
        $_SESSION['error'] = "ไม่พบข้อมูลห้องพัก";
        header("Location: rooms.php");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hotel_id = (int)$_POST['hotel_id'];
    $room_name = trim($_POST['room_name']);
    $price = (float)$_POST['price'];
    $capacity = (int)$_POST['capacity'];
    $image = trim($_POST['image']);

    if (empty($hotel_id) || empty($room_name) || empty($price) || empty($capacity)) {
        $_SESSION['error'] = "กรุณากรอกข้อมูลให้ครบถ้วน";
    } else {
        if ($is_edit) {
            $stmt = $conn->prepare("UPDATE rooms SET hotel_id=?, room_name=?, price=?, capacity=?, image=? WHERE id=?");
            $result = $stmt->execute([$hotel_id, $room_name, $price, $capacity, $image, $id]);
            $msg = "อัปเดตข้อมูลห้องพักเรียบร้อยแล้ว";
        } else {
            $stmt = $conn->prepare("INSERT INTO rooms (hotel_id, room_name, price, capacity, image) VALUES (?, ?, ?, ?, ?)");
            $result = $stmt->execute([$hotel_id, $room_name, $price, $capacity, $image]);
            $msg = "เพิ่มห้องพักใหม่เรียบร้อยแล้ว";
        }

        if ($result) {
            $_SESSION['success'] = $msg;
            header("Location: rooms.php");
            exit;
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาดในการบันทึกข้อมูล";
        }
    }
}

include '../includes/header.php';
?>

<div class="flex flex-col md:flex-row bg-gray-100 min-h-screen">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-1 p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900"><?php echo $is_edit ? 'แก้ไขข้อมูลห้องพัก' : 'เพิ่มห้องพักใหม่'; ?></h1>
            <a href="rooms.php" class="text-gray-600 hover:text-primary transition-colors flex items-center">
                <i class="fa-solid fa-arrow-left mr-2"></i> กลับหน้ารายการ
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-3xl">
            <form method="POST" action="">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    
                    <div class="md:col-span-2">
                        <label for="hotel_id" class="block text-sm font-medium text-gray-700 mb-1">เลือกโรงแรม</label>
                        <select id="hotel_id" name="hotel_id" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3">
                            <option value="">-- เลือกโรงแรม --</option>
                            <?php foreach($hotel_options as $opt): ?>
                                <option value="<?php echo $opt['id']; ?>" <?php echo ($room['hotel_id'] == $opt['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($opt['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="room_name" class="block text-sm font-medium text-gray-700 mb-1">ชื่อห้องพัก / ประเภท</label>
                        <input type="text" id="room_name" name="room_name" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" value="<?php echo htmlspecialchars($room['room_name']); ?>">
                    </div>
                    
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">ราคาต่อคืน (บาท)</label>
                        <input type="number" step="0.01" min="0" id="price" name="price" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" value="<?php echo htmlspecialchars($room['price']); ?>">
                    </div>
                    
                    <div>
                        <label for="capacity" class="block text-sm font-medium text-gray-700 mb-1">ความจุสูงสุด (คน)</label>
                        <input type="number" min="1" id="capacity" name="capacity" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" value="<?php echo htmlspecialchars($room['capacity']); ?>">
                    </div>

                    <div class="md:col-span-2">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">URL รูปภาพห้องพัก</label>
                        <input type="url" id="image" name="image" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" value="<?php echo htmlspecialchars($room['image']); ?>" placeholder="https://example.com/room.jpg">
                        <?php if($room['image']): ?>
                            <div class="mt-2">
                                <img src="<?php echo htmlspecialchars($room['image']); ?>" alt="Preview" class="h-32 object-cover rounded border border-gray-200">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-primary hover:bg-blue-800 text-white font-bold py-2 px-6 rounded-md transition-colors shadow-sm">
                        บันทึกข้อมูล
                    </button>
                </div>
            </form>
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>
