<?php
require_once 'config/database.php';
include 'includes/header.php';

// Fetch featured hotels
$stmt = $conn->query("SELECT id, name, province, description, rating, image FROM hotels ORDER BY rating DESC LIMIT 6");
$featured_hotels = $stmt->fetchAll();
?>

<!-- Hero Section -->
<div class="relative bg-primary">
    <div class="absolute inset-0">
        <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1542314831-c6a4d14d8c53?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Hotel Hero Image">
        <div class="absolute inset-0 hero-overlay mix-blend-multiply"></div>
    </div>
    <div class="relative max-w-7xl mx-auto py-24 px-4 sm:py-32 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl mb-6">
            ค้นพบที่พักในฝันของคุณ
        </h1>
        <p class="mt-4 max-w-3xl mx-auto text-xl text-gray-200">
            จองโรงแรม รีสอร์ท และที่พักคุณภาพทั่วประเทศไทย พร้อมโปรโมชั่นพิเศษมากมาย
        </p>

        <!-- Search Box -->
        <div class="mt-10 max-w-4xl mx-auto bg-white rounded-lg shadow-xl p-4 sm:p-6">
            <form action="pages/hotels.php" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-1">
                    <label for="province" class="block text-sm font-medium text-gray-700 text-left mb-1">จุดหมายปลายทาง</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-location-dot text-gray-400"></i>
                        </div>
                        <input type="text" name="province" id="province" class="pl-10 block w-full border-gray-300 rounded-md focus:ring-primary focus:border-primary border py-2" placeholder="จังหวัดหรือเมือง">
                    </div>
                </div>
                <div class="md:col-span-1">
                    <label for="checkin" class="block text-sm font-medium text-gray-700 text-left mb-1">เช็คอิน</label>
                    <input type="date" name="checkin" id="checkin" class="block w-full border-gray-300 rounded-md focus:ring-primary focus:border-primary border py-2 px-3 text-gray-500">
                </div>
                <div class="md:col-span-1">
                    <label for="checkout" class="block text-sm font-medium text-gray-700 text-left mb-1">เช็คเอาท์</label>
                    <input type="date" name="checkout" id="checkout" class="block w-full border-gray-300 rounded-md focus:ring-primary focus:border-primary border py-2 px-3 text-gray-500">
                </div>
                <div class="md:col-span-1 flex items-end">
                    <button type="submit" class="w-full bg-secondary hover:bg-blue-400 text-white font-bold py-2 px-4 rounded-md transition-colors h-[42px]">
                        <i class="fa-solid fa-search mr-2"></i> ค้นหาที่พัก
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Featured Hotels Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900">โรงแรมยอดนิยม</h2>
        <p class="mt-4 text-lg text-gray-500">สัมผัสประสบการณ์การพักผ่อนระดับพรีเมียมจากโรงแรมที่เราคัดสรรมาเพื่อคุณ</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($featured_hotels as $hotel): ?>
        <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover border border-gray-100 flex flex-col h-full">
            <div class="relative h-48 sm:h-56">
                <img class="w-full h-full object-cover" src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
                <div class="absolute top-4 right-4 bg-white px-2 py-1 rounded text-sm font-bold text-yellow-500 shadow flex items-center">
                    <i class="fa-solid fa-star mr-1"></i> <?php echo number_format($hotel['rating'], 1); ?>
                </div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <div class="flex items-center text-sm text-gray-500 mb-2">
                    <i class="fa-solid fa-location-dot mr-2 text-red-500"></i> <?php echo htmlspecialchars($hotel['province']); ?>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($hotel['name']); ?></h3>
                <p class="text-gray-600 text-sm line-clamp-3 mb-4 flex-grow"><?php echo htmlspecialchars($hotel['description']); ?></p>
                
                <a href="pages/hotel-detail.php?id=<?php echo $hotel['id']; ?>" class="mt-auto block w-full text-center bg-primary hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded transition-colors">
                    ดูรายละเอียด
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="mt-12 text-center">
        <a href="pages/hotels.php" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-primary bg-blue-50 hover:bg-blue-100 transition-colors">
            ดูโรงแรมทั้งหมด <i class="fa-solid fa-arrow-right ml-2"></i>
        </a>
    </div>
</div>

<!-- Benefits Section -->
<div class="bg-white py-16 border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="p-6">
                <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 text-primary mb-6">
                    <i class="fa-solid fa-tags text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">ราคาดีที่สุด</h3>
                <p class="text-gray-600">รับประกันราคาห้องพักที่ถูกที่สุด พร้อมโปรโมชั่นพิเศษสำหรับสมาชิก</p>
            </div>
            <div class="p-6">
                <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 text-primary mb-6">
                    <i class="fa-solid fa-shield-halved text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">ปลอดภัย เชื่อถือได้</h3>
                <p class="text-gray-600">ระบบการจองที่มีความปลอดภัยสูง ปกป้องข้อมูลส่วนตัวของคุณ</p>
            </div>
            <div class="p-6">
                <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 text-primary mb-6">
                    <i class="fa-solid fa-headset text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">บริการลูกค้า 24 ชม.</h3>
                <p class="text-gray-600">ทีมงานพร้อมช่วยเหลือและตอบคำถามคุณตลอด 24 ชั่วโมง</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
