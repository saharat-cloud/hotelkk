<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "คุณไม่มีสิทธิ์เข้าถึงหน้านี้";
    header("Location: ../index.php");
    exit;
}

// Handle Role Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id']) && isset($_POST['role'])) {
    $target_user_id = (int)$_POST['user_id'];
    $role = $_POST['role'];
    
    // Prevent admin from changing their own role to user here
    if ($target_user_id === $_SESSION['user_id'] && $role !== 'admin') {
        $_SESSION['error'] = "ไม่สามารถเปลี่ยนสิทธิ์ของตนเองได้";
    } elseif (in_array($role, ['admin', 'user'])) {
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        if ($stmt->execute([$role, $target_user_id])) {
            $_SESSION['success'] = "อัปเดตสิทธิ์ผู้ใช้เรียบร้อยแล้ว";
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาดในการอัปเดตสิทธิ์";
        }
    }
    header("Location: users.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $target_user_id = (int)$_GET['delete'];
    
    if ($target_user_id === $_SESSION['user_id']) {
        $_SESSION['error'] = "ไม่สามารถลบบัญชีของตนเองได้";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt->execute([$target_user_id])) {
            $_SESSION['success'] = "ลบบัญชีผู้ใช้เรียบร้อยแล้ว";
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาดในการลบข้อมูล";
        }
    }
    header("Location: users.php");
    exit;
}

// Get all users
$stmt = $conn->query("SELECT id, fullname, email, role, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="flex flex-col md:flex-row bg-gray-100 min-h-screen">
    
    <!-- Admin Sidebar -->
    <?php include 'includes/sidebar.php'; ?>
    
    <!-- Admin Content -->
    <div class="flex-1 p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">จัดการผู้ใช้งาน</h1>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-sm border-b border-gray-200">
                            <th class="py-3 px-6 font-medium">ID</th>
                            <th class="py-3 px-6 font-medium">ชื่อ-นามสกุล</th>
                            <th class="py-3 px-6 font-medium">อีเมล</th>
                            <th class="py-3 px-6 font-medium">วันที่สมัคร</th>
                            <th class="py-3 px-6 font-medium">สิทธิ์การใช้งาน</th>
                            <th class="py-3 px-6 font-medium text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if(count($users) > 0): ?>
                            <?php foreach($users as $user): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-6"><?php echo $user['id']; ?></td>
                                <td class="py-3 px-6 font-medium text-gray-900">
                                    <?php echo htmlspecialchars($user['fullname']); ?>
                                    <?php if($user['id'] === $_SESSION['user_id']) echo '<span class="ml-2 text-xs text-primary font-normal">(คุณ)</span>'; ?>
                                </td>
                                <td class="py-3 px-6"><?php echo htmlspecialchars($user['email']); ?></td>
                                <td class="py-3 px-6 text-gray-500"><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></td>
                                <td class="py-3 px-6">
                                    <form method="POST" action="" class="inline-block">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <select name="role" onchange="this.form.submit()" class="border-gray-300 rounded text-xs py-1 pl-2 pr-6 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" <?php echo ($user['id'] === $_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                            <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                            <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <?php if($user['id'] !== $_SESSION['user_id']): ?>
                                        <a href="users.php?delete=<?php echo $user['id']; ?>" onclick="confirmAction(event, 'ยืนยันการลบบัญชี?', 'ข้อมูลผู้ใช้รวมถึงประวัติการจองและรีวิวจะถูกลบทั้งหมด')" class="text-red-500 hover:text-red-700 mx-1" title="ลบผู้ใช้งาน">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-300" title="ไม่สามารถลบตัวเองได้"><i class="fa-solid fa-trash"></i></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">ไม่มีข้อมูลผู้ใช้งาน</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>
