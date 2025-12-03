<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'vendor/autoload.php';
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Detect device type and screen size
function getDeviceType() {
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    // Mobile keywords
    $mobileKeywords = [
        'Mobile', 'Android', 'iPhone', 'iPod', 'BlackBerry',
        'Windows Phone', 'Opera Mini', 'IEMobile', 'WPDesktop',
        'Silk', 'Kindle'
    ];
    
    // Tablet keywords
    $tabletKeywords = ['iPad', 'PlayBook', 'Nexus 7', 'Nexus 10', 'KFAPWI'];
    
    foreach ($tabletKeywords as $keyword) {
        if (stripos($userAgent, $keyword) !== false) {
            return 'tablet';
        }
    }
    
    foreach ($mobileKeywords as $keyword) {
        if (stripos($userAgent, $keyword) !== false) {
            return 'mobile';
        }
    }
    
    return 'desktop';
}

$deviceType = getDeviceType();

// Serve appropriate version
if ($deviceType === 'mobile') {
    include 'index-mobile.php';
    exit;
} elseif ($deviceType === 'tablet') {
    include 'index-tablet.php';
    exit;
}

$appName = $_ENV['APP_NAME'] ?? getenv('APP_NAME') ?? 'DefaultAppName';

$underlined = substr($appName, 0, -1); // "Privateba"
$normal = substr($appName, -1);         // "y"

// Connect to DB
$mysqli = new mysqli(
    $_ENV['DB_HOST'],
    $_ENV['DB_USER'],
    $_ENV['DB_PASSWORD'],
    $_ENV['DB_NAME']
);
$products = [];
if (!$mysqli->connect_error) {
    $result = $mysqli->query('SELECT id, name, description, price FROM products');
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        $result->free();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script>
  window.onbeforeunload = function () {
    window.scrollTo(0, 0);
  };
</script>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="stylesheet.css" />
    <title>The <?php echo htmlspecialchars($appName); ?></title>
</head>
<body>
    <!-- Desktop Header -->
    <header class="desktop-header">
        <div class="header-content">
            <div class="logo-title">The <?php echo htmlspecialchars($appName); ?></div>
            <div class="search-container">
                <input type="search" id="search" placeholder="Search products..." />
                <svg class="search-icon" width="20" height="20" viewBox="0 0 20 20">
                    <path d="M17.545 15.467l-3.779-3.779a6.15 6.15 0 0 0 .898-3.21c0-3.417-2.961-6.377-6.378-6.377A6.185 6.185 0 0 0 2.1 8.287c0 3.416 2.961 6.377 6.377 6.377a6.15 6.15 0 0 0 3.115-.844l3.799 3.801a.953.953 0 0 0 1.346 0l.943-.943c.371-.371.236-.84-.135-1.211zM4.004 8.287a4.282 4.282 0 0 1 4.282-4.283c2.366 0 4.474 2.107 4.474 4.474a4.284 4.284 0 0 1-4.283 4.283c-2.366-.001-4.473-2.109-4.473-4.474z"/>
                </svg>
            </div>
        </div>
    </header>

    <!-- Desktop Welcome Section -->
    <section class="welcome-hero">
        <div class="hero-content">
            <h1 class="hero-title">Welcome to the</h1>
            <h2 class="hero-subtitle"><?php echo htmlspecialchars($appName); ?></h2>
            <p class="hero-description">Explore our featured products</p>
        </div>
    </section>

    <!-- Products Grid -->
    <main class="desktop-main">
        <div class="products-container">
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="desktop-product-card">
                        <div class="product-image-wrapper">
                            <img src="images/products/<?php echo $product['id']; ?>.png" alt="<?php echo htmlspecialchars($product['name']); ?>" class="desktop-product-image" />
                            <div class="product-overlay">
                                <p class="product-desc-hover"><?php echo htmlspecialchars($product['description']); ?></p>
                            </div>
                        </div>
                        <div class="product-info-desktop">
                            <h3 class="product-name-desktop"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-footer-desktop">
                                <!-- Prices and cart removed per request -->
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
    <script>
    window.productsData = <?php echo json_encode($products, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    </script>
    <script src="desktop-search.js"></script>
</body>
</html>

