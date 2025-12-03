<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'vendor/autoload.php';
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesheet-mobile.css" />
    <title>The <?php echo htmlspecialchars($appName); ?></title>
</head>
<body>
    <!-- Mobile Header -->
    <header class="mobile-header">
        <div class="mobile-logo">The <?php echo htmlspecialchars($appName); ?></div>
        <div class="mobile-search-wrapper">
            <input type="search" class="mobile-search" id="mobile-search" placeholder="Search..." />
            <svg class="mobile-search-icon" width="18" height="18" viewBox="0 0 20 20">
                <path d="M17.545 15.467l-3.779-3.779a6.15 6.15 0 0 0 .898-3.21c0-3.417-2.961-6.377-6.378-6.377A6.185 6.185 0 0 0 2.1 8.287c0 3.416 2.961 6.377 6.377 6.377a6.15 6.15 0 0 0 3.115-.844l3.799 3.801a.953.953 0 0 0 1.346 0l.943-.943c.371-.371.236-.84-.135-1.211zM4.004 8.287a4.282 4.282 0 0 1 4.282-4.283c2.366 0 4.474 2.107 4.474 4.474a4.284 4.284 0 0 1-4.283 4.283c-2.366-.001-4.473-2.109-4.473-4.474z"/>
            </svg>
        </div>
    </header>

    <!-- Main Content -->
    <main class="mobile-content">
        <section class="welcome-section">
            <h1 class="welcome-title">Welcome to the</h1>
            <h2 class="app-name"><?php echo htmlspecialchars($appName); ?></h2>
        </section>

        <!-- Products Grid -->
        <section class="products-section">
            <h3 class="products-title">Featured Products</h3>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="mobile-product-card">
                        <img src="images/products/<?php echo $product['id']; ?>.png" alt="<?php echo htmlspecialchars($product['name']); ?>" class="mobile-product-image" />
                        <div class="mobile-product-info">
                            <h4 class="mobile-product-name"><?php echo htmlspecialchars($product['name']); ?></h4>
                            <p class="mobile-product-desc"><?php echo htmlspecialchars($product['description']); ?></p>
                            <div class="mobile-product-footer">
                                <!-- Prices and cart removed per request -->
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <script>
    window.productsData = <?php echo json_encode($products, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    </script>
    <script src="mobile-product-modal.js"></script>
</body>
</html>
