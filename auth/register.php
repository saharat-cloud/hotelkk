<?php
require_once '../config/database.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($fullname) || empty($email) || empty($password)) {
        $_SESSION['error'] = "กรุณากรอกข้อมูลให้ครบถ้วน";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "รูปแบบอีเมลไม่ถูกต้อง";
    } elseif ($password !== $confirm_password) {
        $_SESSION['error'] = "รหัสผ่านไม่ตรงกัน";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $_SESSION['error'] = "อีเมลนี้มีผู้ใช้งานแล้ว";
        } else {
            // Register user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, 'user')");
            if ($stmt->execute([$fullname, $email, $hashed_password])) {
                $_SESSION['success'] = "สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ";
                header("Location: login.php");
                exit;
            } else {
                $_SESSION['error'] = "เกิดข้อผิดพลาดในการสมัครสมาชิก";
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="max-w-md mx-auto my-12 bg-white p-8 border border-gray-200 rounded-lg shadow-sm">
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-primary mb-2">สร้างบัญชีผู้ใช้ใหม่</h2>
        <p class="text-gray-500">กรุณากรอกข้อมูลด้านล่างเพื่อสมัครสมาชิก</p>
    </div>

    <form method="POST" action="">
        <div class="mb-4">
            <label for="fullname" class="block text-sm font-medium text-gray-700 mb-1">ชื่อ-นามสกุล</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-user text-gray-400"></i>
                </div>
                <input type="text" id="fullname" name="fullname" class="pl-10 w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" required value="<?php echo isset($fullname) ? htmlspecialchars($fullname) : ''; ?>">
            </div>
        </div>
        
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">อีเมล</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-envelope text-gray-400"></i>
                </div>
                <input type="email" id="email" name="email" class="pl-10 w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
            </div>
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">รหัสผ่าน</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-lock text-gray-400"></i>
                </div>
                <input type="password" id="password" name="password" class="pl-10 w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" required>
            </div>
        </div>

        <div class="mb-6">
            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">ยืนยันรหัสผ่าน</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-lock text-gray-400"></i>
                </div>
                <input type="password" id="confirm_password" name="confirm_password" class="pl-10 w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" required>
            </div>
        </div>

        <button type="submit" class="w-full bg-primary hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-md transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary shadow-sm">
            สมัครสมาชิก
        </button>
    </form>
    
    <div class="mt-6 text-center text-sm text-gray-600">
        มีบัญชีผู้ใช้แล้ว? <a href="login.php" class="text-primary hover:underline font-medium">เข้าสู่ระบบที่นี่</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
