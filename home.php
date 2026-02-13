<?php
session_start();
include 'config/database.php';

// Cek Login
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

// --- LOGIC FILTER & PENCARIAN ---
$where_clauses = [];

// 1. Cek apakah ada Pencarian (Search)?
$search_keyword = "";
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $search_keyword = mysqli_real_escape_string($conn, $_GET['q']);
    $where_clauses[] = "nama_produk LIKE '%$search_keyword%'";
}

// 2. Cek apakah ada Filter Kategori?
$current_cat = isset($_GET['cat']) ? $_GET['cat'] : '';
if (!empty($current_cat)) {
    $cat_safe = mysqli_real_escape_string($conn, $current_cat);
    $where_clauses[] = "kategori = '$cat_safe'";
}

// 3. Rakit Query SQL
$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

$query = "SELECT * FROM products $where_sql";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - BrewBuddy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="mobile-container" style="background: #FAFAFA;">
        
        <div class="home-header">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <div>
                    <p style="font-size: 12px; color: #A1887F;">Selamat Pagi,</p>
                    <h3 style="font-size: 20px; color: #3E2723; font-weight: 700;"><?= $_SESSION['user_name']; ?> 👋</h3>
                </div>
                <?php 
                    // Cek ada foto di DB gak? Kalau gak ada pake inisial
                    $photo_url = "https://ui-avatars.com/api/?name=" . $_SESSION['user_name'] . "&background=6F4E37&color=fff";
                    // (Nanti kalau fitur upload foto profil udah jalan, logicnya bisa ditambah di sini)
                ?>
                <a href="profile.php">
                    <img src="<?= $photo_url; ?>" style="width: 40px; border-radius: 50%;">
                </a>
            </div>
            
            <form action="home.php" method="GET" class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" name="q" class="search-input" placeholder="Cari kopi favoritmu..." value="<?= htmlspecialchars($search_keyword); ?>">
                
                <?php if(!empty($search_keyword) || !empty($current_cat)): ?>
                    <a href="home.php" class="filter-btn" style="background: #ef5350; text-decoration:none;">
                        <i class="fas fa-times"></i>
                    </a>
                <?php else: ?>
                    <button type="submit" class="filter-btn"><i class="fas fa-arrow-right"></i></button>
                <?php endif; ?>
            </form>
        </div>

        <div class="category-scroll">
            <a href="home.php" class="cat-pill <?= ($current_cat == '') ? 'active' : ''; ?>" style="text-decoration: none;">
                <i class="fas fa-mug-hot"></i> All
            </a>
            
            <a href="home.php?cat=Coffee" class="cat-pill <?= ($current_cat == 'Coffee') ? 'active' : ''; ?>" style="text-decoration: none;">
                <i class="fas fa-coffee"></i> Coffee
            </a>
            
            <a href="home.php?cat=Non-Coffee" class="cat-pill <?= ($current_cat == 'Non-Coffee') ? 'active' : ''; ?>" style="text-decoration: none;">
                <i class="fas fa-snowflake"></i> Non-Coffee
            </a>
            
            <a href="home.php?cat=Pastry" class="cat-pill <?= ($current_cat == 'Pastry') ? 'active' : ''; ?>" style="text-decoration: none;">
                <i class="fas fa-cookie"></i> Pastry
            </a>
        </div>

        <h4 class="section-title">
            <?php 
                if(!empty($search_keyword)) { echo "Hasil pencarian: '" . htmlspecialchars($search_keyword) . "'"; }
                elseif(!empty($current_cat)) { echo "Kategori: " . $current_cat; }
                else { echo "Popular Brews 🔥"; }
            ?>
        </h4>
        
        <div class="product-grid">
            
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    
                    <div class="product-card">
                        <a href="product_detail.php?id=<?= $row['id']; ?>" style="text-decoration: none;">
                            <img src="<?= $row['gambar']; ?>" class="product-img">
                            <div class="product-title"><?= $row['nama_produk']; ?></div>
                            <div class="product-meta">
                                <?= $row['kategori']; ?> • ⭐ <?= $row['rating']; ?>
                            </div>
                        </a>
                        
                        <div class="price-row">
                            <div class="product-price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></div>
                            
                            <form action="actions/add_to_cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $row['id']; ?>">
                                <input type="hidden" name="quantity" value="1"> <button type="submit" name="add_to_cart" class="btn-add-brown">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: span 2; text-align: center; padding: 40px 0; color: #888;">
                    <i class="fas fa-search" style="font-size: 40px; margin-bottom: 10px; opacity: 0.5;"></i>
                    <p>Yah, menu yang kamu cari nggak ada nih.</p>
                    <a href="home.php" style="color: #6F4E37; font-weight: 700;">Lihat semua menu</a>
                </div>
            <?php endif; ?>

        </div>

        <?php include 'includes/navbar.php'; ?>

    </div>

</body>
</html>