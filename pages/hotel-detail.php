<?php
require_once '../config/database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: hotels.php");
    exit;
}

$hotel_id = $_GET['id'];

// Get hotel info
$stmt = $conn->prepare("SELECT * FROM hotels WHERE id = ?");
$stmt->execute([$hotel_id]);
$hotel = $stmt->fetch();

if (!$hotel) {
    header("Location: hotels.php");
    exit;
}

// Get rooms
$stmt = $conn->prepare("SELECT * FROM rooms WHERE hotel_id = ?");
$stmt->execute([$hotel_id]);
$rooms = $stmt->fetchAll();

// Get reviews
$stmt = $conn->prepare("SELECT r.*, u.fullname FROM reviews r JOIN users u ON r.user_id = u.id WHERE hotel_id = ? ORDER BY r.created_at DESC");
$stmt->execute([$hotel_id]);
$reviews = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="bg-gray-100 pb-12">
    <!-- Hotel Header Image -->
    <div class="w-full h-64 md:h-96 relative">
        <img src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        <div class="absolute bottom-0 left-0 w-full p-6 text-white max-w-7xl mx-auto md:px-8">
            <div class="flex items-center mb-2">
                <span class="bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded flex items-center shadow-sm">
                    <i class="fa-solid fa-star mr-1"></i> <?php echo number_format($hotel['rating'], 1); ?>
                </span>
                <span class="ml-3 text-sm flex items-center">
                    <i class="fa-solid fa-location-dot mr-1"></i> <?php echo htmlspecialchars($hotel['province']); ?>
                </span>
            </div>
            <h1 class="text-3xl md:text-5xl font-bold mb-2 shadow-sm"><?php echo htmlspecialchars($hotel['name']); ?></h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 -mt-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Main Content: Description & Rooms -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Description Box -->
                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 pb-2 border-b">รายละเอียดที่พัก</h2>
                    <p class="text-gray-700 leading-relaxed mb-6">
                        <?php echo nl2br(htmlspecialchars($hotel['description'])); ?>
                    </p>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-3">ที่อยู่</h3>
                    <p class="text-gray-600 flex items-start">
                        <i class="fa-solid fa-map-location-dot mt-1 mr-2 text-primary"></i> 
                        <?php echo htmlspecialchars($hotel['address']); ?>
                    </p>
                </div>
                
                <!-- Rooms List -->
                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 pb-2 border-b">ห้องพักที่ว่าง</h2>
                    
                    <?php if(count($rooms) > 0): ?>
                        <div class="space-y-6">
                            <?php foreach($rooms as $room): ?>
                            <div class="flex flex-col sm:flex-row border border-gray-200 rounded-lg overflow-hidden">
                                <div class="sm:w-1/3 h-48 sm:h-auto">
                                    <img src="<?php echo htmlspecialchars($room['image']); ?>" alt="<?php echo htmlspecialchars($room['room_name']); ?>" class="w-full h-full object-cover">
                                </div>
                                <div class="p-5 flex flex-col justify-between sm:w-2/3">
                                    <div>
                                        <div class="flex justify-between items-start mb-2">
                                            <h3 class="text-xl font-bold text-gray-900"><?php echo htmlspecialchars($room['room_name']); ?></h3>
                                            <span class="text-lg font-bold text-primary">฿<?php echo number_format($room['price']); ?> <span class="text-xs text-gray-500 font-normal">/คืน</span></span>
                                        </div>
                                        <div class="flex items-center text-sm text-gray-600 mb-4">
                                            <i class="fa-solid fa-user-group mr-2"></i> เข้าพักได้สูงสุด <?php echo htmlspecialchars($room['capacity']); ?> ท่าน
                                        </div>
                                        <div class="flex flex-wrap gap-2 mb-4">
                                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded"><i class="fa-solid fa-wifi mr-1"></i> Wi-Fi ฟรี</span>
                                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded"><i class="fa-solid fa-snowflake mr-1"></i> แอร์</span>
                                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded"><i class="fa-solid fa-tv mr-1"></i> ทีวี</span>
                                        </div>
                                    </div>
                                    <div class="mt-4 text-right">
                                        <?php if(isset($_SESSION['user_id'])): ?>
                                            <a href="book.php?room_id=<?php echo $room['id']; ?>" class="inline-block bg-primary hover:bg-blue-800 text-white font-bold py-2 px-6 rounded transition-colors shadow-sm">
                                                จองห้องนี้
                                            </a>
                                        <?php else: ?>
                                            <a href="../auth/login.php" class="inline-block bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded transition-colors shadow-sm">
                                                เข้าสู่ระบบเพื่อจอง
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8 text-gray-500">
                            ยังไม่มีห้องพักเปิดให้บริการในขณะนี้
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Sidebar: Reviews -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200 sticky top-24">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fa-solid fa-comments text-primary mr-2"></i> รีวิวจากลูกค้า
                    </h2>
                    
                    <?php if(count($reviews) > 0): ?>
                        <div class="space-y-4 max-h-[600px] overflow-y-auto pr-2 custom-scrollbar">
                            <?php foreach($reviews as $review): ?>
                            <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-gray-800 text-sm"><?php echo htmlspecialchars($review['fullname']); ?></span>
                                    <span class="text-yellow-500 text-xs">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <?php if($i <= $review['rating']): ?>
                                                <i class="fa-solid fa-star"></i>
                                            <?php else: ?>
                                                <i class="fa-regular fa-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </span>
                                </div>
                                <div class="text-xs text-gray-400 mb-2">
                                    <?php echo date('d M Y', strtotime($review['created_at'])); ?>
                                </div>
                                <p class="text-gray-600 text-sm italic">"<?php echo htmlspecialchars($review['comment']); ?>"</p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-6 text-gray-500 text-sm">
                            <i class="fa-regular fa-comment-dots text-3xl mb-2 text-gray-300"></i><br>
                            ยังไม่มีรีวิวสำหรับโรงแรมนี้
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f1f1; 
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #c1c1c1; 
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8; 
}
</style>

<?php include '../includes/footer.php'; ?>
