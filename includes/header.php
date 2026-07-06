<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Get the base URL dynamically based on the current directory structure
$base_url = "http://" . $_SERVER['SERVER_NAME'] . "/hotelkk"; 
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Stay - Modern Hotel Booking</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',
                        secondary: '#60A5FA',
                        accent: '#F3F4F6'
                    }
                }
            }
        }
    </script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="flex flex-col min-h-screen">

<!-- Navbar -->
<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="<?php echo $base_url; ?>/index.php" class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-bold text-primary"><i class="fa-solid fa-hotel mr-2"></i>Grand Stay</span>
                </a>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-4">
                <a href="<?php echo $base_url; ?>/index.php" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md font-medium transition-colors">หน้าแรก</a>
                <a href="<?php echo $base_url; ?>/pages/hotels.php" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md font-medium transition-colors">โรงแรมทั้งหมด</a>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['role'] === 'admin'): ?>
                        <a href="<?php echo $base_url; ?>/admin/index.php" class="text-red-600 hover:text-red-800 px-3 py-2 rounded-md font-medium transition-colors">Admin Panel</a>
                    <?php endif; ?>
                    <div class="relative group">
                        <button class="flex items-center text-gray-700 hover:text-primary px-3 py-2 rounded-md font-medium transition-colors">
                            <i class="fa-solid fa-user-circle text-xl mr-2"></i> <?php echo htmlspecialchars($_SESSION['fullname']); ?>
                        </button>
                    </div>
                    <a href="<?php echo $base_url; ?>/auth/logout.php" onclick="confirmAction(event, 'ยืนยันการออกจากระบบ?', 'คุณต้องการออกจากระบบใช่หรือไม่?')" class="bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-md font-medium transition-colors border border-red-200">ออกจากระบบ</a>
                <?php else: ?>
                    <a href="<?php echo $base_url; ?>/auth/login.php" class="text-primary hover:text-primary-dark px-3 py-2 rounded-md font-medium transition-colors">เข้าสู่ระบบ</a>
                    <a href="<?php echo $base_url; ?>/auth/register.php" class="bg-primary hover:bg-blue-800 text-white px-4 py-2 rounded-md font-medium transition-colors shadow-sm">สมัครสมาชิก</a>
                <?php endif; ?>
            </div>
            
            <!-- Mobile menu button -->
            <div class="flex items-center md:hidden">
                <button type="button" id="mobile-menu-button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="md:hidden hidden bg-white border-t" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="<?php echo $base_url; ?>/index.php" class="text-gray-700 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">หน้าแรก</a>
            <a href="<?php echo $base_url; ?>/pages/hotels.php" class="text-gray-700 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">โรงแรมทั้งหมด</a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <a href="<?php echo $base_url; ?>/admin/index.php" class="text-red-600 hover:text-red-800 block px-3 py-2 rounded-md text-base font-medium">Admin Panel</a>
                <?php endif; ?>
                <div class="text-gray-700 block px-3 py-2 rounded-md text-base font-medium border-t mt-2 pt-2">
                    <i class="fa-solid fa-user-circle mr-2"></i> <?php echo htmlspecialchars($_SESSION['fullname']); ?>
                </div>
                <a href="<?php echo $base_url; ?>/auth/logout.php" onclick="confirmAction(event, 'ยืนยันการออกจากระบบ?', 'คุณต้องการออกจากระบบใช่หรือไม่?')" class="text-red-600 hover:text-red-800 block px-3 py-2 rounded-md text-base font-medium">ออกจากระบบ</a>
            <?php else: ?>
                <a href="<?php echo $base_url; ?>/auth/login.php" class="text-primary hover:text-primary-dark block px-3 py-2 rounded-md text-base font-medium">เข้าสู่ระบบ</a>
                <a href="<?php echo $base_url; ?>/auth/register.php" class="bg-primary text-white block px-3 py-2 rounded-md text-base font-medium">สมัครสมาชิก</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="flex-grow">
    <!-- Notifications placeholder -->
    <?php if(isset($_SESSION['success'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showAlert('success', 'สำเร็จ!', '<?php echo $_SESSION['success']; ?>');
            });
        </script>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if(isset($_SESSION['error'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showAlert('error', 'ข้อผิดพลาด!', '<?php echo $_SESSION['error']; ?>');
            });
        </script>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
