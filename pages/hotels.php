<?php
require_once '../config/database.php';
include '../includes/header.php';

// Filter logic
$where_clauses = [];
$params = [];

if (isset($_GET['province']) && !empty($_GET['province'])) {
    $where_clauses[] = "province LIKE ?";
    $params[] = "%" . $_GET['province'] . "%";
}

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

$sql = "SELECT id, name, province, description, rating, image FROM hotels $where_sql ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$hotels = $stmt->fetchAll();
?>

<!-- Header -->
<div class="bg-primary text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-4">ค้นหาโรงแรมที่ใช่สำหรับคุณ</h1>
        <p class="text-gray-200 max-w-2xl mx-auto">เลือกดูโรงแรมทั้งหมดของเรา หรือค้นหาตามจุดหมายปลายทางที่คุณต้องการ</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row gap-8">
        
        <!-- Sidebar Filter -->
        <div class="w-full md:w-1/4">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-24">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fa-solid fa-filter mr-2 text-primary"></i> ค้นหา & กรองข้อมูล
                </h2>
                <form action="" method="GET">
                    <div class="mb-4">
                        <label for="province" class="block text-sm font-medium text-gray-700 mb-1">จังหวัด/เมือง</label>
                        <input type="text" name="province" id="province" value="<?php echo isset($_GET['province']) ? htmlspecialchars($_GET['province']) : ''; ?>" class="w-full border-gray-300 rounded-md focus:ring-primary focus:border-primary border py-2 px-3" placeholder="ค้นหาจังหวัด...">
                    </div>
                    
                    <button type="submit" class="w-full bg-primary hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-md transition-colors mt-4">
                        ค้นหา
                    </button>
                    
                    <?php if(!empty($_GET)): ?>
                        <a href="hotels.php" class="block text-center w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-md transition-colors mt-2">
                            ล้างการค้นหา
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <!-- Hotel List -->
        <div class="w-full md:w-3/4">
            <div class="mb-6 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800">ผลการค้นหา: <span class="text-primary"><?php echo count($hotels); ?></span> แห่ง</h2>
            </div>
            
            <?php if(count($hotels) > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
                    <?php foreach ($hotels as $hotel): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden card-hover flex flex-col h-full">
                        <div class="relative h-48">
                            <img class="w-full h-full object-cover" src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
                            <div class="absolute top-4 right-4 bg-white px-2 py-1 rounded text-sm font-bold text-yellow-500 shadow flex items-center">
                                <i class="fa-solid fa-star mr-1"></i> <?php echo number_format($hotel['rating'], 1); ?>
                            </div>
                        </div>
                        <div class="p-5 flex flex-col flex-grow">
                            <div class="flex items-center text-xs text-gray-500 mb-2 uppercase tracking-wide font-semibold">
                                <i class="fa-solid fa-location-dot mr-1 text-red-500"></i> <?php echo htmlspecialchars($hotel['province']); ?>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($hotel['name']); ?></h3>
                            <p class="text-gray-600 text-sm line-clamp-2 mb-4 flex-grow"><?php echo htmlspecialchars($hotel['description']); ?></p>
                            
                            <a href="hotel-detail.php?id=<?php echo $hotel['id']; ?>" class="mt-auto block w-full text-center bg-blue-50 hover:bg-primary hover:text-white text-primary border border-primary font-semibold py-2 px-4 rounded transition-colors">
                                ดูรายละเอียดห้องพัก
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-white p-10 text-center rounded-lg border border-gray-200 shadow-sm">
                    <div class="inline-block bg-gray-100 p-4 rounded-full mb-4">
                        <i class="fa-solid fa-search-minus text-4xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">ไม่พบโรงแรมที่คุณค้นหา</h3>
                    <p class="text-gray-500">ลองเปลี่ยนคำค้นหา หรือล้างตัวกรองเพื่อดูโรงแรมทั้งหมด</p>
                    <a href="hotels.php" class="mt-4 inline-block bg-primary text-white py-2 px-6 rounded-md hover:bg-blue-800 transition-colors">ดูโรงแรมทั้งหมด</a>
                </div>
            <?php endif; ?>
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>
