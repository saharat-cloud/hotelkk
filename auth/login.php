<?php
require_once '../config/database.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "กรุณากรอกอีเมลและรหัสผ่าน";
    } else {
        $stmt = $conn->prepare("SELECT id, fullname, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['success'] = "เข้าสู่ระบบสำเร็จ";
            
            if ($user['role'] === 'admin') {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../index.php");
            }
            exit;
        } else {
            $_SESSION['error'] = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";
        }
    }
}

include '../includes/header.php';
?>

<div class="max-w-md mx-auto my-12 bg-white p-8 border border-gray-200 rounded-lg shadow-sm">
    <div class="text-center mb-8">
        <div class="inline-block bg-blue-50 text-primary p-3 rounded-full mb-4">
            <i class="fa-solid fa-hotel text-3xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">ยินดีต้อนรับกลับมา</h2>
        <p class="text-gray-500">เข้าสู่ระบบเพื่อดำเนินการต่อ</p>
    </div>

    <form method="POST" action="">
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">อีเมล</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-envelope text-gray-400"></i>
                </div>
                <input type="email" id="email" name="email" class="pl-10 w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
            </div>
        </div>

        <div class="mb-6">
            <div class="flex justify-between mb-1">
                <label for="password" class="block text-sm font-medium text-gray-700">รหัสผ่าน</label>
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-lock text-gray-400"></i>
                </div>
                <input type="password" id="password" name="password" class="pl-10 w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3" required>
            </div>
        </div>

        <button type="submit" class="w-full bg-primary hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-md transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary shadow-sm">
            เข้าสู่ระบบ
        </button>
    </form>
    
    <div class="mt-6 text-center text-sm text-gray-600">
        ยังไม่มีบัญชีผู้ใช้? <a href="register.php" class="text-primary hover:underline font-medium">สมัครสมาชิกที่นี่</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
