<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $id > 0;
$hotel = ['name' => '', 'province' => '', 'description' => '', 'address' => '', 'rating' => '0.0', 'image' => ''];

if ($is_edit) {
    $stmt = $conn->prepare("SELECT * FROM hotels WHERE id = ?");
    $stmt->execute([$id]);
    $hotel = $stmt->fetch();
    if (!$hotel) {
        $_SESSION['error'] = "ไม่พบข้อมูลโรงแรม";
        header("Location: hotels.php");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $province = trim($_POST['province']);
    $description = trim($_POST['description']);
    $address = trim($_POST['address']);
    $rating = (float)$_POST['rating'];
    $image = trim($_POST['image']);

    if (empty($name) || empty($province) || empty($description) || empty($address)) {
        $_SESSION['error'] = "กรุณากรอกข้อมูลให้ครบถ้วน";
    } else {
        if ($is_edit) {
            $stmt = $conn->prepare("UPDATE hotels SET name=?, province=?, description=?, address=?, rating=?, image=? WHERE id=?");
            $result = $stmt->execute([$name, $province, $description, $address, $rating, $image, $id]);
            $msg = "อัปเดตข้อมูลโรงแรมเรียบร้อยแล้ว";
        } else {
            $stmt = $conn->prepare("INSERT INTO hotels (name, province, description, address, rating, image) VALUES (?, ?, ?, ?, ?, ?)");
            $result = $stmt->execute([$name, $province, $description, $address, $rating, $image]);
            $msg = "เพิ่มโรงแรมใหม่เรียบร้อยแล้ว";
        }

        if ($result) {
            $_SESSION['success'] = $msg;
            header("Location: hotels.php");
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
            <h1 class="text-2xl font-bold text-gray-900"><?php echo $is_edit ? 'แก้ไขข้อมูลโรงแรม' : 'เพิ่มโรงแรมใหม่'; ?></h1>
            <a href="hotels.php" class="text-gray-600 hover:text-primary transition-colors flex items-center">
                <i class="fa-solid fa-arrow-left mr-2"></i> กลับหน้ารายการ
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-3xl">
            <form method="POST" action="">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">ชื่อโรงแรม</label>
                        <input type="text" id="name" name="name" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" value="<?php echo htmlspecialchars($hotel['name']); ?>">
                    </div>
                    
                    <div>
                        <label for="province" class="block text-sm font-medium text-gray-700 mb-1">จังหวัด</label>
                        <input type="text" id="province" name="province" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" value="<?php echo htmlspecialchars($hotel['province']); ?>">
                    </div>
                    
                    <div>
                        <label for="rating" class="block text-sm font-medium text-gray-700 mb-1">เรตติ้ง (0.0 - 5.0)</label>
                        <input type="number" step="0.1" min="0" max="5" id="rating" name="rating" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" value="<?php echo htmlspecialchars($hotel['rating']); ?>">
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">ที่อยู่</label>
                        <textarea id="address" name="address" required rows="2" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3"><?php echo htmlspecialchars($hotel['address']); ?></textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">รายละเอียด</label>
                        <textarea id="description" name="description" required rows="4" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3"><?php echo htmlspecialchars($hotel['description']); ?></textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">URL รูปภาพ</label>
                        <input type="url" id="image" name="image" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" value="<?php echo htmlspecialchars($hotel['image']); ?>" placeholder="https://example.com/image.jpg">
                        <?php if($hotel['image']): ?>
                            <div class="mt-2">
                                <img src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="Preview" class="h-32 object-cover rounded border border-gray-200">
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
