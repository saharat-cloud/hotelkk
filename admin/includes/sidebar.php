<?php
// Get the current script name to determine active menu
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="w-full md:w-64 bg-white shadow-md">
    <div class="p-6 border-b border-gray-100">
        <h2 class="text-xl font-bold text-gray-800"><i class="fa-solid fa-gauge-high mr-2 text-primary"></i> Dashboard</h2>
    </div>
    <div class="p-4">
        <ul class="space-y-2">
            <li>
                <a href="index.php" class="block py-2 px-4 rounded transition-colors <?php echo ($current_page == 'index.php') ? 'bg-blue-50 text-primary font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-primary'; ?>">
                    <i class="fa-solid fa-chart-pie mr-2 w-5 text-center"></i> สถิติภาพรวม
                </a>
            </li>
            <li>
                <a href="hotels.php" class="block py-2 px-4 rounded transition-colors <?php echo ($current_page == 'hotels.php' || $current_page == 'hotel_form.php') ? 'bg-blue-50 text-primary font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-primary'; ?>">
                    <i class="fa-solid fa-hotel mr-2 w-5 text-center"></i> จัดการโรงแรม
                </a>
            </li>
            <li>
                <a href="rooms.php" class="block py-2 px-4 rounded transition-colors <?php echo ($current_page == 'rooms.php' || $current_page == 'room_form.php') ? 'bg-blue-50 text-primary font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-primary'; ?>">
                    <i class="fa-solid fa-bed mr-2 w-5 text-center"></i> จัดการห้องพัก
                </a>
            </li>
            <li>
                <a href="bookings.php" class="block py-2 px-4 rounded transition-colors <?php echo ($current_page == 'bookings.php') ? 'bg-blue-50 text-primary font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-primary'; ?>">
                    <i class="fa-solid fa-calendar-check mr-2 w-5 text-center"></i> จัดการการจอง
                </a>
            </li>
            <li>
                <a href="users.php" class="block py-2 px-4 rounded transition-colors <?php echo ($current_page == 'users.php') ? 'bg-blue-50 text-primary font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-primary'; ?>">
                    <i class="fa-solid fa-users mr-2 w-5 text-center"></i> จัดการผู้ใช้
                </a>
            </li>
        </ul>
    </div>
</div>
