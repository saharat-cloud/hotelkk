</main>

<!-- Footer -->
<footer class="bg-gray-800 text-white pt-10 pb-6 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            <div>
                <h3 class="text-xl font-bold mb-4 flex items-center"><i class="fa-solid fa-hotel mr-2"></i>Grand Stay</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    เราคือผู้ให้บริการจองโรงแรมออนไลน์ชั้นนำที่มุ่งมั่นมอบประสบการณ์การพักผ่อนที่ดีที่สุดให้กับคุณ ด้วยตัวเลือกโรงแรมคุณภาพและราคาที่คุ้มค่า
                </p>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-4 border-b border-gray-700 pb-2">ลิงก์ด่วน</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo $base_url; ?>/index.php" class="text-gray-400 hover:text-white transition-colors">หน้าแรก</a></li>
                    <li><a href="<?php echo $base_url; ?>/pages/hotels.php" class="text-gray-400 hover:text-white transition-colors">โรงแรมทั้งหมด</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">โปรโมชั่น</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">ติดต่อเรา</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-4 border-b border-gray-700 pb-2">ติดต่อเรา</h3>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><i class="fa-solid fa-location-dot w-5 text-center mr-2"></i> 123 ถ.สุขุมวิท กรุงเทพมหานคร 10110</li>
                    <li><i class="fa-solid fa-phone w-5 text-center mr-2"></i> 02-123-4567</li>
                    <li><i class="fa-solid fa-envelope w-5 text-center mr-2"></i> support@grandstay.com</li>
                </ul>
                <div class="mt-4 flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fa-brands fa-facebook text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fa-brands fa-twitter text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fa-brands fa-instagram text-xl"></i></a>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-700 pt-6 text-center text-sm text-gray-400">
            &copy; <?php echo date('Y'); ?> Grand Stay. All rights reserved. Designed for Demo.
        </div>
    </div>
</footer>

<!-- Main JS -->
<script src="<?php echo $base_url; ?>/assets/js/main.js"></script>
</body>
</html>
