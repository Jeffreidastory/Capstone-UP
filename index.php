<?php
    require_once "connect.php";
    require_once "Session.php";
    
    // Check if user is logged in and is a customer
    if (isset($_SESSION['user_id']) && $_SESSION['role_id'] != 4) {
        // If not a customer, redirect to appropriate dashboard
        switch($_SESSION['role_id']) {
            case 3: // Crew
                header("Location: kfood_crew/dashboard.php");
                exit();
            case 2: // Admin
                header("Location: kfood_admin/admin_pg.php");
                exit();
            case 1: // Super Admin
                header("Location: kfood_admin/SA_login.php");
                exit();
        }
    }
    
    $isLoggedIn = isset($_SESSION['user_id']);
    
    // Check for logout message
    $logoutMessage = '';
    if (isset($_COOKIE['logout_message'])) {
        $logoutMessage = $_COOKIE['logout_message'];
        setcookie('logout_message', '', time() - 3600, '/'); // Clear the cookie
    }
    
    // Fetch products
    $select_products = mysqli_query($conn, "SELECT * FROM `products`");
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="K-Food Delight - Experience authentic Korean fusion cuisine in Quezon City">
        <title>K-Food Delights</title>
    <style>
        /* Global settings and variables */
        :root {
            --font-primary: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-heading: 'Montserrat', -apple-system, BlinkMacSystemFont, sans-serif;
            --color-primary: #FF7F50;
            --color-primary-dark: #FF6B6B;
            --color-accent: #FFB75E;
            --color-text: #2D3436;
            --color-text-light: #636E72;
            --shadow-soft: 0 4px 20px rgba(0,0,0,0.08);
            --shadow-hover: 0 8px 30px rgba(255,127,80,0.15);
            --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 80px; /* Adjust based on your navbar height */
        }
        
        body {
            font-family: var(--font-primary);
            color: var(--color-text);
            line-height: 1.6;
            scroll-snap-type: y proximity;
        }

        /* Add scroll snap points to major sections */
        .hero-section,
        .menu-section,
        .about-section,
        .contact-section {
            scroll-snap-align: start;
            scroll-snap-stop: always;
        }

        /* Enhanced Typography */
        h1, h2, h3, h4, h5, h6,
        .hero-title,
        .menu-title,
        .about-title,
        .contact-title,
        .footer-section h3,
        .modal-header h2,
        .category-btn,
        .nav-container .logo a {
            font-family: var(--font-heading);
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .explore-menu-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 14px 34px;
            background: linear-gradient(45deg, var(--color-primary-dark), var(--color-accent));
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 500;
            transition: var(--transition-smooth);
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .explore-menu-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.35);
        }
        
        .explore-menu-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(255,255,255,0.1), rgba(255,255,255,0));
            transition: var(--transition-smooth);
            transform: translateX(-100%);
        }
        
        .explore-menu-btn:hover::after {
            transform: translateX(100%);
        }
        
        .explore-menu-btn i {
            margin-left: 5px;
            transition: var(--transition-smooth);
        }
        
        .explore-menu-btn:hover i {
            transform: translateX(8px);
        }
    </style>
    <link rel="stylesheet" href="css/theme-colors.css">
    <link rel="stylesheet" href="css/modern-style.css">
    <link rel="stylesheet" href="css/new-style.css">
    <link rel="stylesheet" href="css/preloader.css">
    <link rel="stylesheet" href="css/contact-style.css">
    <link rel="stylesheet" href="css/navbar-modern.css">
    <link rel="stylesheet" href="css/navbar-glass.css">
    <link rel="stylesheet" href="css/navbar-transition.css">
    <link rel="stylesheet" href="css/navbar-content-contrast.css">
    <link rel="stylesheet" href="css/enhanced-modals.css">
    <link rel="stylesheet" href="css/cart-notifications.css">
    <link rel="stylesheet" href="css/sections.css">
    <link rel="stylesheet" href="css/products.css">
    <link rel="stylesheet" href="css/hero.css">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="css/quality-improvements.css">
    <link rel="stylesheet" href="css/enhanced-cart.css">
    <link rel="stylesheet" href="css/enhanced-modals-header.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="images/logo.png">
    <link rel="icon" type="image/png" href="images/favicon.png">
</head>
<body>
 
<div id="pre-loader">
        <img src="images/preloader.gif" alt="Loading...">
    </div>

    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <button class="mobile-menu-btn" aria-label="Toggle menu">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="logo">
                    <img src="images/logo.png" alt="K-Food Logo" class="nav-logo">
                    <a href="#home">K-Food Delights</a>
                </div>
            </div>

            <div class="nav-center">
                <div class="nav-links">
                    <a href="#home" class="nav-link active">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                    <a href="#order" class="nav-link">
                        <i class="fas fa-utensils"></i>
                        <span>Menu</span>
                    </a>
                    <a href="#aboutus" class="nav-link">
                        <i class="fas fa-info-circle"></i>
                        <span>About</span>
                    </a>
                    <a href="#contacts" class="nav-link">
                        <i class="fas fa-envelope"></i>
                        <span>Contact</span>
                    </a>
                </div>
            </div>

            <div class="nav-right">
                <button id="cartBtn" class="cart-button" aria-label="Shopping cart">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Cart</span>
                    <span class="cart-count">0</span>
                </button>
                <?php if (isset($_SESSION['user_id'])): ?>
                <button id="myOrdersBtn" class="my-orders-button" aria-label="My Orders">
                    <i class="fas fa-clipboard-list"></i>
                    <span>My Orders</span>
                </button>
                <?php endif; ?>
                <?php if (isset($_SESSION['user_id'])): ?>
                <div class="profile-menu">
                    <button class="user-button" id="profileBtn">
                        <div class="user-button-content">
                            <?php
                                if(isset($_SESSION['email'])){
                                    $email = $_SESSION['email'];
                                    $stmt = $conn->prepare("SELECT firstName, lastName, profile_picture FROM users WHERE email = ?");
                                    $stmt->bind_param("s", $email);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    if ($row = $result->fetch_assoc()) {
                                        $fullName = htmlspecialchars($row['firstName']) . ' ' . htmlspecialchars($row['lastName']);
                                        $_SESSION['full_name'] = $fullName;
                                        $_SESSION['profile_picture'] = $row['profile_picture'];
                                        if (!empty($row['profile_picture']) && file_exists('uploaded_img/' . $row['profile_picture'])) {
                                            echo '<img src="uploaded_img/' . htmlspecialchars($row['profile_picture']) . '" alt="Profile" class="profile-icon profile-picture">';
                                        } else {
                                            echo '<i class="fas fa-user-circle profile-icon"></i>';
                                        }
                                    }
                                    $stmt->close();
                                }
                            ?>
                            <span class="username"><?php echo isset($_SESSION['full_name']) ? $_SESSION['full_name'] : ''; ?></span>
                        </div>
                    </button>
                    <div class="profile-dropdown" id="profileMenu">
                        <div class="profile-header">
                            <?php
                                if (isset($_SESSION['profile_picture']) && !empty($_SESSION['profile_picture']) && file_exists('uploaded_img/' . $_SESSION['profile_picture'])) {
                                    echo '<img src="uploaded_img/' . htmlspecialchars($_SESSION['profile_picture']) . '" alt="Profile" class="dropdown-icon profile-picture">';
                                } else {
                                    echo '<i class="fas fa-user-circle dropdown-icon"></i>';
                                }
                            ?>
                            <div class="profile-info">
                                <h4><?php echo isset($_SESSION['full_name']) ? $_SESSION['full_name'] : ''; ?></h4>
                            </div>
                        </div>
                        <div class="profile-links">
                            <a href="profile.php" class="profile-link">
                                <i class="fas fa-user-edit"></i> Edit Profile
                            </a>
                            <a href="order_history.php" class="profile-link">
                                <i class="fas fa-history"></i> Order History
                            </a>
                            <a href="#" class="profile-link">
                                <i class="fas fa-cog"></i> Settings
                            </a>
                            <a href="logout.php" class="profile-link">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <button class="user-button" id="Userbtn">
                    <i class="fas fa-user"></i> Login
                </button>
                <?php endif; ?>
            </div>
        </div>

        <button class="mobile-menu-btn">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</nav>

<?php if ($logoutMessage): ?>
<div class="notification success fade-out">
    <i class="fas fa-check-circle"></i>
    <?php echo htmlspecialchars($logoutMessage); ?>
</div>
<?php endif; ?>

<div class="hero-section" id="home">
    <div class="hero-background">
        <video autoplay loop muted playsinline poster="images/hero-bg.jpg">
            <source src="videos/vid-bg.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="overlay"></div>
    </div>
    <div class="hero-content">
        <h1 class="hero-title">K-FOOD DELIGHTS</h1>
        <p class="hero-subtitle">Experience the perfect blend of traditional flavors and modern creativity</p>
        <a href="menu_products.php" class="explore-menu-btn">
            Explore Our Menu
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>
       
   
   
    <section class="menu-section" id="order">
        <div class="menu-container">
            <div class="section-header">
                <h2 class="menu-title">
                    <i class="fas fa-utensils"></i>
                    Our Menu
                </h2>
                <p class="menu-subtitle">Discover our selection of delicious K-FOOD DELIGHTS</p>
                <div class="title-decoration">
                    <span class="line"></span>
                    <i class="fas fa-star"></i>
                    <span class="line"></span>
                </div>
            </div>
            
            <!-- Search bar: matches Kfood Delights style -->
            <div class="search-container">
                <input id="productSearch" class="search-input" type="search" placeholder="Search products..." aria-label="Search products">
                <span class="clear-search" aria-label="Clear search"></span>
            </div>
            
            <div class="menu-categories">
                <button class="category-btn active" data-category="all">Best Sellers</button>
                <?php
                // Fetch unique categories
                $category_query = "SELECT DISTINCT category_name FROM product_categories ORDER BY id";
                $category_result = mysqli_query($conn, $category_query);
                while ($category = mysqli_fetch_assoc($category_result)) {
                    $cat_name = htmlspecialchars($category['category_name']);
                    $cat_data = strtolower(str_replace(' ', '-', $category['category_name']));
                    echo "<button class='category-btn' data-category='{$cat_data}'>{$cat_name}</button>";
                }
                ?>
            </div>

        <div class="products-grid">
            <?php
            // Fetch products with their category names
            $select_products = mysqli_query($conn, "SELECT p.*, pc.category_name 
                FROM `products` p 
                LEFT JOIN `product_categories` pc ON p.category_id = pc.id");
            if (mysqli_num_rows($select_products) > 0) {
                while ($row = mysqli_fetch_assoc($select_products)) {
                    $category_class = strtolower(str_replace(' ', '-', $row['category_name']));
            ?>
            <div class="product-card" data-id="<?php echo $row['id']; ?>" data-category="<?php echo $category_class; ?>">
                <div class="product-image">
                    <?php 
                        $imagePath = 'uploaded_img/' . $row['image'];
                        $fallbackImage = 'images/product-placeholder.jpg';
                        $imageUrl = file_exists($imagePath) ? $imagePath : $fallbackImage;
                    ?>
                    <img src="<?php echo $imageUrl; ?>" 
                         alt="<?php echo htmlspecialchars($row['name']); ?>"
                         loading="lazy"
                         onerror="this.src='<?php echo $fallbackImage; ?>'"
                         class="product-img" />
                    <?php if (isset($row['is_popular']) && $row['is_popular']): ?>
                        <div class="product-badge">Popular</div>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <h3 class="product-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                    <?php if (isset($row['description']) && $row['description']): ?>
                        <p class="product-description"><?php echo htmlspecialchars($row['description']); ?></p>
                    <?php endif; ?>
                    <div class="product-footer">
                        <div class="product-price">₱<?php echo number_format($row['price'], 2); ?></div>
                        <button class="add-to-cart-btn">
                            <i class="fas fa-shopping-cart"></i>
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<p>No products available at the moment.</p>";
            }
            ?>           
        </section>     
    </div> <!-- Close products-grid -->
    </section> <!-- Close menu-section -->

    <section class="about-section" id="aboutus">
        <div class="about-container">
            <h2 class="about-title">
                <i class="fas fa-store"></i>
                About Us
            </h2>
            <div class="about-text">
                <p>
                    K-Food Delight, in Philam, Quezon City, offers delicious homemade Filipino-fusion cuisine. Owners Michelle J. Javillo and Krystal E. Selisana create unique dishes, from lasagna and sushi to their signature spicy chicken pastil. We cater to students, families, professionals, and anyone craving exciting flavors. We're passionate about providing high-quality food and memorable dining experiences, and we strive to be Quezon City's leading provider of innovative Filipino-fusion dishes.
                </p>
            </div>
            <div class="restaurant-features">
                <div class="feature">
                    <i class="fas fa-utensils"></i>
                    <span>Unique Fusion Dishes</span>
                </div>
                <div class="feature">
                    <i class="fas fa-star"></i>
                    <span>Quality Service</span>
                </div>
                <div class="feature">
                    <i class="fas fa-heart"></i>
                    <span>Made with Love</span>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-section" id="contacts">
        <div class="contact-container">
            <h2 class="contact-title">
                <i class="fas fa-envelope"></i>
                Contact
            </h2>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-grid">
                        <div class="contact-item location-item">
                            <div class="location-header">
                                <i class="fas fa-map-marker-alt"></i>
                                <div class="location-text">
                                    <h3>Our Location</h3>
                                    <p>123 Philam, Quezon City</p>
                                </div>
                            </div>
                            <div class="map-container">
                                <iframe 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3860.4013774815307!2d121.02153661527576!3d14.632700989779654!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b7c755d3a56b%3A0x1c54ea704a228c06!2sPhilam%2C%20Quezon%20City%2C%20Metro%20Manila!5e0!3m2!1sen!2sph!4v1625641234567!5m2!1sen!2sph"
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                        <div class="contact-details">
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <p>+63 912 345 6789</p>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <p>info@kfooddelight.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <div id="ordersModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-clipboard-list"></i> Your Orders</h2>
                <button id="closeOrdersBtn" class="close-btn">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="orders-list">
                <!-- Orders will be loaded here dynamically -->
            </div>
        </div>
    </div>

    <div id="cartModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-shopping-cart"></i> Your Cart</h2>
                <button id="closeCartBtn" class="close-btn">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="cartItems" class="cart-items">
                <!-- Empty cart message will be shown here when cart is empty -->
                <div class="empty-cart" style="display: none;">
                    <i class="fas fa-shopping-basket"></i>
                    <p>Your cart is empty</p>
                    <button class="explore-menu-btn" onclick="closeCartModal()">
                        <i class="fas fa-utensils"></i>
                        Explore Menu
                    </button>
                </div>
            </div>
            <div class="cart-summary">
                <div class="summary-row">
                    <span class="summary-label">Subtotal</span>
                    <span class="summary-value" id="cartSubtotal">₱0.00</span>
                </div>
                <div class="summary-row summary-total">
                    <span class="summary-label">Total</span>
                    <span class="summary-value" id="cartTotal">₱0.00</span>
                </div>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <button id="checkoutBtn" class="checkout-btn">
                        <i class="fas fa-check"></i> Proceed to Checkout
                    </button>
                <?php else: ?>
                    <button id="checkoutBtn" class="checkout-btn" onclick="window.location.href='loginpage.php'">
                        <i class="fas fa-sign-in-alt"></i> Login to Checkout
                    </button>
                    <p class="login-notice">Please log in to complete your order</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <button id="scrollToTopBtn" class="scroll-top-btn" title="Go to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>K-Food Delight</h3>
                <p>Experience the perfect blend of Korean and Filipino cuisine.</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/kfood.delight" target="_blank" class="social-link"><i class="fab fa-facebook"></i></a>
                    <a href="https://www.instagram.com/kfood.delight" target="_blank" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="https://ph.shp.ee/L1qVnut" target="_blank" class="social-link"><i class="fa-solid fa-shop"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#order">Menu</a></li>
                    <li><a href="#aboutus">About Us</a></li>
                    <li><a href="#contacts">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Operating Hours</h3>
                <ul class="hours-list">
                    <li>Monday - Friday: 10:00 AM - 9:00 PM</li>
                    <li>Saturday: 11:00 AM - 9:00 PM</li>
                    <li>Sunday: 11:00 AM - 8:00 PM</li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Newsletter</h3>
                <p>Subscribe to get special offers and updates!</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Enter your email">
                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 K-Food Delight. All rights reserved.</p>
        </div>
    </footer>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Login button handler
        const Userbtn = document.getElementById("Userbtn");
        if (Userbtn) {
            Userbtn.addEventListener("click", function() {
                window.location.href = 'loginpage.php';
            });
        }

        // Profile menu handler
        const profileBtn = document.getElementById("profileBtn");
        const profileMenu = document.getElementById("profileMenu");
        
        if (profileBtn && profileMenu) {
            profileBtn.addEventListener("click", function(e) {
                e.stopPropagation();
                profileMenu.classList.toggle("show");
            });

            document.addEventListener("click", function(e) {
                if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
                    profileMenu.classList.remove("show");
                }
            });
        }

        // Checkout button handler
        const checkoutBtn = document.getElementById("checkoutBtn");
        if (checkoutBtn) {
            checkoutBtn.addEventListener("click", function() {
                <?php if (!isset($_SESSION['user_id'])): ?>
                window.location.href = 'loginpage.php';
                <?php else: ?>
                window.location.href = 'checkout.php';
                <?php endif; ?>
            });
        }
    });

    // Enhanced Preloader
    document.addEventListener("DOMContentLoaded", function() {
        const loader = document.getElementById('pre-loader');
        const minimumLoadTime = 1500; // 1.5 seconds minimum display time
        const startTime = Date.now();

        window.addEventListener('load', function() {
            const currentTime = Date.now();
            const elapsedTime = currentTime - startTime;
            const remainingTime = Math.max(0, minimumLoadTime - elapsedTime);

            setTimeout(function() {
                if (loader) {
                    loader.classList.add('fade-out');
                    setTimeout(() => {
                        loader.style.display = 'none';
                    }, 500);
                }
            }, remainingTime);
        });

        // Handle page transitions - but NOT for anchor links (same page navigation)
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (link && link.href && !link.target && !e.ctrlKey && !e.shiftKey) {
                // Check if it's an anchor link (starts with #)
                const href = link.getAttribute('href');
                if (href && href.startsWith('#')) {
                    // It's an anchor link, don't show preloader
                    return;
                }
                
                // Check if it's a link to the same page
                const currentUrl = window.location.href.split('#')[0];
                const linkUrl = link.href.split('#')[0];
                if (currentUrl === linkUrl) {
                    // Same page navigation, don't show preloader
                    return;
                }
                
                // It's a different page, show preloader
                e.preventDefault();
                loader.style.display = 'flex';
                loader.classList.remove('fade-out');
                
                setTimeout(() => {
                    window.location.href = link.href;
                }, 500);
            }
        });
    });
    </script>

    <script>
        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('productSearch');
            const clearButton = document.querySelector('.clear-search');

            if (searchInput && clearButton) {
                searchInput.addEventListener('input', function() {
                    clearButton.style.display = this.value ? 'block' : 'none';
                });

                clearButton.addEventListener('click', function() {
                    searchInput.value = '';
                    clearButton.style.display = 'none';
                    searchInput.dispatchEvent(new Event('input'));
                    searchInput.focus();
                });
            }
        });

        // Category filtering
        document.addEventListener('DOMContentLoaded', function() {
            const categoryButtons = document.querySelectorAll('.category-btn');
            const productCards = document.querySelectorAll('.product-card');

            categoryButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Remove active class from all buttons
                    categoryButtons.forEach(btn => btn.classList.remove('active'));
                    // Add active class to clicked button
                    button.classList.add('active');

                    const category = button.getAttribute('data-category');

                    // Show all products if 'all' is selected, otherwise filter by category
                    productCards.forEach(card => {
                        if (category === 'all' || card.getAttribute('data-category') === category) {
                            card.style.display = 'block';
                            // Add animation class
                            card.classList.add('fade-in');
                        } else {
                            card.style.display = 'none';
                            card.classList.remove('fade-in');
                        }
                    });
                });
            });
        });
    </script>

    <style>
        /* Product Image Optimizations */
        .product-img {
            width: 100%;
            height: 200px; /* Fixed height for consistency */
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.3s ease;
            background-color: #f8f8f8; /* Light gray background while loading */
        }

        .product-img:not([src*="placeholder"]) {
            transform: scale(1);
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-img:not([src*="placeholder"]) {
            transform: scale(1.05);
        }

        .product-image {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            background: linear-gradient(45deg, #f8f8f8, #ffffff);
        }

        .product-image::before {
            content: "";
            display: block;
            padding-top: 75%; /* 4:3 Aspect ratio */
        }

        .product-image img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Animation for products */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        .coming-soon-message {
            text-align: center;
            padding: 40px;
            background: rgba(255, 107, 107, 0.1);
            border-radius: 10px;
            margin: 20px 0;
        }

        .coming-soon-message i {
            font-size: 2rem;
            color: #FF6B6B;
            margin-bottom: 10px;
        }

        .coming-soon-message p {
            color: #666;
            font-size: 1.1rem;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Category button styles */
        .menu-categories {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .category-btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 25px;
            background: #f5f5f5;
            color: #333;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .category-btn:hover {
            background: #FF7F50;
            color: white;
            transform: translateY(-2px);
        }

        .category-btn.active {
            background: #FF7F50;
            color: white;
            box-shadow: 0 4px 12px rgba(255, 127, 80, 0.2);
        }

        /* Custom search input styling */
        .search-container {
            position: relative;
            max-width: 400px;
            margin: 0 auto;
        }

        .search-input {
            width: 100%;
            padding: 10px 35px 10px 15px;
            border: 2px solid #f0f0f0;
            border-radius: 25px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 2px rgba(255, 127, 80, 0.1);
        }

        .clear-search {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
            font-size: 18px;
            display: none;
            width: 20px;
            height: 20px;
            line-height: 20px;
            text-align: center;
            transition: color 0.3s ease;
        }

        .clear-search::before {
            /* content: '×'; */
        }

        .clear-search:hover {
            color: var(--color-primary);
        }

        /* Hide default clear button */
        .search-input::-webkit-search-cancel-button,
        .search-input::-ms-clear {
            display: none;
        }
    </style>

    <script src="js/cartItemTemplate.js"></script>
    <!-- Product Detail Modal -->
    <div id="productDetailModal" class="product-detail-modal">
        <div class="product-modal-content">
            <div class="product-modal-header">
                <h2><i class="fas fa-utensils"></i> Product Details</h2>
                <button class="modal-close-btn" onclick="closeProductModal()" aria-label="Close modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="product-modal-body">
                <div class="modal-image-container">
                    <img src="" alt="" class="modal-product-image" id="modalProductImage" loading="lazy">
                </div>
                <div class="modal-product-info">
                    <h3 class="modal-product-name" id="modalProductName"></h3>
                    <p class="modal-product-description" id="modalProductDescription"></p>
                    <div class="modal-product-price" id="modalProductPrice"></div>
                    <div class="modal-action-buttons">
                        <button class="modal-add-to-cart" onclick="addToCartFromModal(this)" data-product-id="">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/cart-handler-new.js"></script>
    <script src="js/script.js"></script>
    <script src="js/smooth-scroll.js"></script>
    <script src="js/customer_PR.js"></script>
    <script src="js/orders-modal.js"></script>
    <script src="js/order-placement.js"></script>
    <script src="js/menu-filter.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="js/navbar-scroll.js"></script>
    <script src="js/navbar-transition.js"></script>

    <script>
    // Product Modal Functions
    function showProductModal(productId, name, description, price, image) {
        const modal = document.getElementById('productDetailModal');
        const modalImage = document.getElementById('modalProductImage');
        const modalName = document.getElementById('modalProductName');
        const modalDescription = document.getElementById('modalProductDescription');
        const modalPrice = document.getElementById('modalProductPrice');
        const addToCartBtn = modal.querySelector('.modal-add-to-cart');

        // Preload image
        const img = new Image();
        img.onload = function() {
            modalImage.src = this.src;
            modalImage.alt = name;
            modal.style.display = 'block';
            requestAnimationFrame(() => {
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            });
        };
        img.src = 'uploaded_img/' + image;

        modalName.textContent = name;
        modalDescription.textContent = description || 'No description available';
        modalPrice.textContent = '₱' + parseFloat(price).toFixed(2);
        addToCartBtn.setAttribute('data-product-id', productId);
    }

    function closeProductModal() {
        const modal = document.getElementById('productDetailModal');
        modal.classList.remove('show');
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 300); // Match the CSS transition duration
    }

    // Close modal when clicking outside
    document.getElementById('productDetailModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeProductModal();
        }
    });

    // Add click handlers to all product cards
    document.addEventListener('DOMContentLoaded', function() {
        const productCards = document.querySelectorAll('.product-card');
        productCards.forEach(card => {
            card.addEventListener('click', function(e) {
                // Don't open modal if clicking the Add to Cart button
                if (!e.target.classList.contains('add-to-cart-btn') && !e.target.closest('.add-to-cart-btn')) {
                    const productId = this.getAttribute('data-id');
                    const name = this.querySelector('.product-name').textContent;
                    const description = this.querySelector('.product-description')?.textContent || 'No description available';
                    const priceText = this.querySelector('.product-price').textContent;
                    const price = parseFloat(priceText.replace('₱', ''));
                    const image = this.querySelector('img').getAttribute('src').split('/').pop();

                    showProductModal(productId, name, description, price, image);
                }
            });
        });
    });

    function addToCartFromModal(button) {
        const productId = button.getAttribute('data-product-id');
        // Find the original add to cart button for this product
        const originalButton = document.querySelector(`.product-card[data-id="${productId}"] .add-to-cart-btn`);
        if (originalButton) {
            originalButton.click(); // Trigger the click event on the original button
        }
        closeProductModal();
    }
    </script>

</body>
</html>
