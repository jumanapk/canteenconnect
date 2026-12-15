<?php
/**
 * CanteenConnect - Food Menu Page
 *
 * Displays searchable, category-filterable food items fetched dynamically
 * from `food_items` and `categories` via PDO prepared statements.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Food Menu - CanteenConnect';
$basePath  = '../';

$flashSuccess = '';
$flashError   = '';

// Placeholder for backend cart handler (ready for $_SESSION['cart'] integration)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // Member 2 / Member 3: Handle add-to-cart POST action into $_SESSION['cart'] here.
}

if (!empty($_SESSION['flash_success'])) {
    $flashSuccess = (string) $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}
if (!empty($_SESSION['flash_error'])) {
    $flashError = (string) $_SESSION['flash_error'];
    unset($_SESSION['flash_error']);
}

// Read GET filter parameters safely
$searchQuery        = trim((string) ($_GET['search'] ?? ''));
$selectedCategoryId = (isset($_GET['category']) && ctype_digit((string) $_GET['category']))
    ? (int) $_GET['category']
    : 0;

$categories = [];
$foodItems  = [];
$dbErrorMsg = '';

try {
    // Fetch categories for filter pills
    $catStmt = $pdo->prepare('SELECT category_id, category_name FROM categories ORDER BY category_name ASC');
    $catStmt->execute();
    $categories = $catStmt->fetchAll();

    // Fetch food items joined with categories using prepared statement filters
    $sql = 'SELECT f.food_id, f.food_name, f.category_id, f.description, f.price, f.quantity, f.image, f.availability,
                   c.category_name
            FROM food_items f
            LEFT JOIN categories c ON f.category_id = c.category_id
            WHERE 1 = 1';
    $params = [];

    if ($searchQuery !== '') {
        $sql .= ' AND f.food_name LIKE :search';
        $params[':search'] = '%' . $searchQuery . '%';
    }

    if ($selectedCategoryId > 0) {
        $sql .= ' AND f.category_id = :category_id';
        $params[':category_id'] = $selectedCategoryId;
    }

    $sql .= ' ORDER BY f.availability DESC, f.food_name ASC';

    $foodStmt = $pdo->prepare($sql);
    $foodStmt->execute($params);
    $foodItems = $foodStmt->fetchAll();
} catch (PDOException $e) {
    error_log('CanteenConnect Menu DB Error: ' . $e->getMessage());
    $dbErrorMsg = 'Unable to load menu items right now. Please try again shortly.';
}

/**
 * Resolves a stored food image path cleanly without breaking relative paths.
 */
if (!function_exists('resolveFoodImageSrc')) {
    function resolveFoodImageSrc(?string $imagePath): string
    {
        $imagePath = trim((string) $imagePath);
        if ($imagePath === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $imagePath) === 1 || str_starts_with($imagePath, '../') || str_starts_with($imagePath, '/')) {
            return $imagePath;
        }
        if (str_starts_with($imagePath, 'assets/')) {
            return '../' . $imagePath;
        }
        return '../assets/images/' . $imagePath;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="py-4 py-md-5">
    <div class="container">

        <!-- Menu Header & Search Bar -->
        <div class="cc-card p-4 p-md-5 mb-4">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-6">
                    <span class="badge rounded-pill px-3 py-2 mb-2" style="background-color: var(--cc-beige-soft); color: var(--cc-brown-dark); border: 1px solid var(--cc-border-tan);">
                        <i class="bi bi-cup-hot me-1"></i>Today's Campus Canteen
                    </span>
                    <h1 class="h2 fw-bold mb-1">Explore the Food Menu</h1>
                    <p class="cc-text-muted mb-0">
                        Browse available snacks, meals, and beverages, then add items directly to your order cart.
                    </p>
                </div>

                <div class="col-12 col-lg-6">
                    <form method="GET" action="menu.php" class="d-flex flex-column flex-sm-row gap-2">
                        <?php if ($selectedCategoryId > 0): ?>
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars((string) $selectedCategoryId, ENT_QUOTES, 'UTF-8'); ?>">
                        <?php endif; ?>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text"
                                   class="form-control"
                                   name="search"
                                   placeholder="Search food items..."
                                   value="<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>"
                                   aria-label="Search food items">
                        </div>
                        <button type="submit" class="btn btn-brown btn-lg px-4">
                            Search
                        </button>
                        <?php if ($searchQuery !== '' || $selectedCategoryId > 0): ?>
                            <a href="menu.php" class="btn btn-outline-brown btn-lg px-3" title="Reset filters">
                                Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Category Filter Pills -->
            <div class="mt-4 pt-3 border-top d-flex flex-wrap align-items-center gap-2">
                <span class="small fw-semibold cc-text-muted me-1">Categories:</span>
                <?php
                $allQuery = $searchQuery !== '' ? '?search=' . rawurlencode($searchQuery) : '';
                $allActive = $selectedCategoryId === 0;
                ?>
                <a href="menu.php<?php echo htmlspecialchars($allQuery, ENT_QUOTES, 'UTF-8'); ?>"
                   class="btn btn-sm rounded-pill px-3 <?php echo $allActive ? 'btn-brown' : 'btn-beige'; ?>">
                    All Items
                </a>

                <?php foreach ($categories as $category): ?>
                    <?php
                    $catId     = (int) ($category['category_id'] ?? 0);
                    $catName   = (string) ($category['category_name'] ?? '');
                    $isActive  = $selectedCategoryId === $catId;
                    $catParams = ['category' => $catId];
                    if ($searchQuery !== '') {
                        $catParams['search'] = $searchQuery;
                    }
                    $catUrl = 'menu.php?' . http_build_query($catParams);
                    ?>
                    <a href="<?php echo htmlspecialchars($catUrl, ENT_QUOTES, 'UTF-8'); ?>"
                       class="btn btn-sm rounded-pill px-3 <?php echo $isActive ? 'btn-brown' : 'btn-beige'; ?>">
                        <?php echo htmlspecialchars($catName, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Alerts -->
        <?php if ($dbErrorMsg !== ''): ?>
            <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div><?php echo htmlspecialchars($dbErrorMsg, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        <?php endif; ?>

        <?php if ($flashSuccess !== ''): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div><?php echo htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8'); ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($flashError !== ''): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div><?php echo htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8'); ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Food Items Grid / Empty State -->
        <?php if (empty($foodItems)): ?>
            <div class="cc-card p-5 text-center">
                <div class="cc-icon-box mx-auto mb-3" style="width: 68px; height: 68px; font-size: 2rem;">
                    <i class="bi bi-cup-straw"></i>
                </div>
                <?php if ($searchQuery !== '' || $selectedCategoryId > 0): ?>
                    <h2 class="h4 fw-bold mb-2">No matching food items found</h2>
                    <p class="cc-text-muted mb-4 mx-auto" style="max-width: 480px;">
                        We couldn't find any canteen items matching your current search or category filter.
                    </p>
                    <a href="menu.php" class="btn btn-brown px-4">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>View Full Menu
                    </a>
                <?php else: ?>
                    <h2 class="h4 fw-bold mb-2">Menu items coming soon</h2>
                    <p class="cc-text-muted mb-4 mx-auto" style="max-width: 480px;">
                        No food items have been added to the canteen menu yet. Once the admin adds items, they will appear here automatically.
                    </p>
                    <a href="dashboard.php" class="btn btn-outline-brown px-4">
                        <i class="bi bi-speedometer2 me-1"></i>Back to Dashboard
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
                <?php foreach ($foodItems as $item): ?>
                    <?php
                    $foodId       = (int) ($item['food_id'] ?? 0);
                    $foodName     = (string) ($item['food_name'] ?? 'Food Item');
                    $categoryName = (string) ($item['category_name'] ?? 'General');
                    $description  = trim((string) ($item['description'] ?? ''));
                    if ($description === '') {
                        $description = 'Freshly prepared at the campus canteen.';
                    }
                    $price        = number_format((float) ($item['price'] ?? 0), 2);
                    $stockQty     = (int) ($item['quantity'] ?? 0);
                    $isAvailable  = ((int) ($item['availability'] ?? 0) === 1) && ($stockQty > 0);
                    $imageSrc     = resolveFoodImageSrc($item['image'] ?? '');
                    $maxOrderQty  = $stockQty > 0 ? min($stockQty, 20) : 1;
                    ?>
                    <div class="col">
                        <div class="cc-feature-card h-100 d-flex flex-column overflow-hidden">
                            <!-- Food Image / Fallback -->
                            <div class="position-relative" style="height: 190px; background-color: var(--cc-beige-soft); border-bottom: 1px solid var(--cc-border-tan);">
                                <?php if ($imageSrc !== ''): ?>
                                    <img src="<?php echo htmlspecialchars($imageSrc, ENT_QUOTES, 'UTF-8'); ?>"
                                         alt="<?php echo htmlspecialchars($foodName, ENT_QUOTES, 'UTF-8'); ?>"
                                         class="w-100 h-100 object-fit-cover"
                                         onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                                    <div class="d-none w-100 h-100 d-flex flex-column align-items-center justify-content-center cc-text-muted">
                                        <i class="bi bi-cup-hot fs-1 mb-1"></i>
                                        <span class="small">No Image</span>
                                    </div>
                                <?php else: ?>
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center cc-text-muted">
                                        <i class="bi bi-cup-hot fs-1 mb-1"></i>
                                        <span class="small">Campus Special</span>
                                    </div>
                                <?php endif; ?>

                                <span class="position-absolute top-0 end-0 m-2 badge rounded-pill <?php echo $isAvailable ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $isAvailable ? 'Available' : 'Out of Stock'; ?>
                                </span>
                            </div>

                            <!-- Card Body -->
                            <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <span class="badge rounded-pill" style="background-color: var(--cc-beige-soft); color: var(--cc-brown-dark); border: 1px solid var(--cc-border-tan);">
                                        <?php echo htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                    <span class="fw-bold fs-5" style="color: var(--cc-brown-primary);">
                                        &#8377;<?php echo htmlspecialchars($price, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </div>

                                <h2 class="h5 fw-bold mb-2">
                                    <?php echo htmlspecialchars($foodName, ENT_QUOTES, 'UTF-8'); ?>
                                </h2>

                                <p class="cc-text-muted small mb-3 flex-grow-1">
                                    <?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?>
                                </p>

                                <!-- Add to Cart Form (ready for $_SESSION['cart']) -->
                                <form method="POST" action="" class="mt-auto pt-2 border-top">
                                    <input type="hidden" name="action" value="add_to_cart">
                                    <input type="hidden" name="food_id" value="<?php echo htmlspecialchars((string) $foodId, ENT_QUOTES, 'UTF-8'); ?>">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light">Qty</span>
                                        <input type="number"
                                               class="form-control"
                                               name="quantity"
                                               value="1"
                                               min="1"
                                               max="<?php echo htmlspecialchars((string) $maxOrderQty, ENT_QUOTES, 'UTF-8'); ?>"
                                               aria-label="Quantity for <?php echo htmlspecialchars($foodName, ENT_QUOTES, 'UTF-8'); ?>"
                                               <?php echo $isAvailable ? '' : 'disabled'; ?>>
                                        <button type="submit"
                                                class="btn btn-brown px-3"
                                                <?php echo $isAvailable ? '' : 'disabled'; ?>>
                                            <i class="bi bi-cart-plus me-1"></i>Add to Cart
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
