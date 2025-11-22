<?php
session_start();
include('includes/db.php');

// Fetch categories
$categoryQuery = $dbh->query('SELECT * FROM Categories');
$categories = $categoryQuery->fetchAll(PDO::FETCH_ASSOC);

// Handle category selection
$selectedCategoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;

// Fetch featured packages for the "Popular Packages" section
$featuredPackageQuery = $dbh->query('SELECT * FROM Packages WHERE featured = TRUE AND status = "active" LIMIT 3');
$featuredPackages = $featuredPackageQuery->fetchAll(PDO::FETCH_ASSOC);

// Fetch packages from the database
$packagesPerPage = 6; // Show 5 packages per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $packagesPerPage;

// Prepare base query with status filter
$baseQuery = 'SELECT * FROM Packages WHERE status = "active"';

// Add category filter if selected
if ($selectedCategoryId) {
    $baseQuery .= ' AND category_id = :category_id';
}

// Add pagination
$baseQuery .= ' LIMIT :offset, :limit';

// Prepare and execute the package query
$packageQuery = $dbh->prepare($baseQuery);

if ($selectedCategoryId) {
    $packageQuery->bindValue(':category_id', $selectedCategoryId, PDO::PARAM_INT);
}
$packageQuery->bindValue(':offset', $offset, PDO::PARAM_INT);
$packageQuery->bindValue(':limit', $packagesPerPage, PDO::PARAM_INT);
$packageQuery->execute();
$packages = $packageQuery->fetchAll(PDO::FETCH_ASSOC);

// Count total packages for pagination
$countQuery = 'SELECT COUNT(*) AS total FROM Packages WHERE status = "active"';
if ($selectedCategoryId) {
    $countQuery .= ' AND category_id = :category_id';
}

// Prepare and execute the count query
$totalPackagesQuery = $dbh->prepare($countQuery);
if ($selectedCategoryId) {
    $totalPackagesQuery->bindValue(':category_id', $selectedCategoryId, PDO::PARAM_INT);
}
$totalPackagesQuery->execute();
$totalPackages = $totalPackagesQuery->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($totalPackages / $packagesPerPage);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make My Holiday - Discover Your Next Adventure</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.8rem;
        }

        .navbar-nav .nav-link {
            color: var(--secondary-color);
            font-weight: 500;
            transition: color 0.3s ease;
            margin: 0 10px;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary-color);
        }

        .hero-section {
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('data:image/jpeg;base64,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') no-repeat center center;
    background-size: cover;
    height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    text-align: center;
    margin-bottom: 50px;
}

        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-content p {
            font-size: 1.3rem;
            max-width: 600px;
            margin: 0 auto 2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .search-form {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 50px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 10px;
            max-width: 600px;
            margin: 0 auto;
        }

        .search-form input {
            border: none;
            box-shadow: none;
            border-radius: 50px;
            padding-left: 20px;
        }

        .search-form button {
            background-color: var(--primary-color);
            color: #fff;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
        }

        .category-sidebar {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            padding: 30px;
            position: sticky;
            top: 100px;
        }

        .category-sidebar h3 {
            color: var(--secondary-color);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 1.4rem;
        }

        .category-list {
            list-style-type: none;
            padding: 0;
        }

        .category-item {
            margin-bottom: 15px;
        }

        .category-link {
            display: block;
            padding: 12px 20px;
            background-color: #f8f9fa;
            border-radius: 10px;
            color: var(--secondary-color);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .category-link:hover, .category-link.active {
            background-color: var(--primary-color);
            color: #ffffff;
            transform: translateX(5px);
        }

        .package-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #fff;
            height: 100%;
            border: none;
        }

        .package-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        .package-card img {
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .package-card:hover img {
            transform: scale(1.05);
        }

        .package-card-body {
            padding: 25px;
            display: flex;
            flex-direction: column;
            height: calc(100% - 250px);
        }

        .package-card-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }

        .package-card-price {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .package-card-duration {
            font-size: 1rem;
            color: #7f8c8d;
            margin-bottom: 15px;
        }

        .package-card-description {
            font-size: 1rem;
            color: #7f8c8d;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .package-card .btn {
            background-color: var(--primary-color);
            color: #fff;
            transition: background-color 0.3s ease, transform 0.3s ease;
            border-radius: 50px;
            padding: 12px 25px;
            align-self: flex-start;
            font-weight: 600;
        }

        .package-card .btn:hover {
            background-color: #2980b9;
            transform: translateY(-3px);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .pagination .page-link {
            color: var(--primary-color);
        }

        .popular-packages {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            padding: 50px;
            margin-top: 50px;
            margin-bottom: 50px;
        }

        .popular-packages h2 {
            color: var(--secondary-color);
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
            font-size: 2.5rem;
        }

        footer {
            background-color: var(--secondary-color);
            color: #fff;
            padding: 30px 0;
            text-align: center;
        }

        footer p {
            margin-bottom: 0;
        }

        footer a {
            color: var(--primary-color);
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
        <a class="navbar-brand" href="index.php">
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ5ywfOfVKW1WFVHfU8aJ3rbnqATo1d4veCuA&s/" alt="Make My Holiday Logo" style="max-height: 60px; width: auto;" class="me-2">
    Make My Holiday
</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about_us.php"><i class="fas fa-info-circle me-1"></i> About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact_us.php"><i class="fas fa-envelope me-1"></i> Contact</a>
                    </li>
                    <li class="nav-item">
    <a class="nav-link" href="tourists/login.php">
        <i class="fas fa-user-friends me-1"></i>
        Tourist Login</a>
    
</li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1>Discover Your Next Adventure</h1>
                <p>Explore amazing travel packages and create unforgettable memories</p>
                <form action="search.php" method="GET" class="d-flex search-form">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search for packages..." aria-label="Search">
                    <button class="btn" type="submit">Search</button>
                </form>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="category-sidebar">
                    <h3>Explore Categories</h3>
                    <ul class="category-list">
                        <li class="category-item">
                            <a href="index.php" class="category-link <?php echo !$selectedCategoryId ? 'active' : ''; ?>">
                                All Categories
                            </a>
                        </li>
                        <?php foreach ($categories as $category): ?>
                            <li class="category-item">
                                <a href="index.php?category_id=<?php echo $category['category_id']; ?>" class="category-link <?php echo $selectedCategoryId == $category['category_id'] ? 'active' : ''; ?>">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="col-md-9">
                <h2 class="mb-4">Explore Our Packages</h2>
                <div class="row">
                    <?php if (empty($packages)): ?>
                        <div class="col-md-12">
                            <p>No packages available in this category.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($packages as $package): ?>
                            <div class="col-md-6 mb-4">
                                <div class="card package-card">
                                    <img src="images/<?php echo htmlspecialchars($package['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($package['name']); ?>">
                                    <div class="card-body package-card-body">
                                        <h5 class="card-title package-card-title"><?php echo htmlspecialchars($package['name']); ?></h5>
                                        <p class="card-text package-card-price">Rs <?php echo number_format($package['price']); ?></p>
                                        <p class="card-text package-card-duration"><i class="far fa-clock me-2"></i><?php echo htmlspecialchars($package['duration']); ?></p>
                                        <p class="card-text package-card-description"><?php echo htmlspecialchars(substr($package['description'], 0, 100)); ?>...</p>
                                        <a href="package_details.php?package_id=<?php echo $package['package_id']; ?>" class="btn btn-primary mt-auto">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mt-5">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="index.php?page=<?php echo $i; ?>&category_id=<?php echo $selectedCategoryId; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Popular Packages Section -->
    <div class="container popular-packages">
        <h2>Popular Packages</h2>
        <div class="row">
            <?php if (empty($featuredPackages)): ?>
                <div class="col-md-12 text-center">
                    <p>No popular packages available at the moment. Please check back later!</p>
                </div>
            <?php else: ?>
                <?php foreach ($featuredPackages as $package): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card package-card">
                            <img src="images/<?php echo htmlspecialchars($package['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($package['name']); ?>">
                            <div class="card-body package-card-body">
                                <h5 class="card-title package-card-title"><?php echo htmlspecialchars($package['name']); ?></h5>
                                <p class="card-text package-card-price">Rs <?php echo number_format($package['price']); ?></p>
                                <p class="card-text package-card-duration"><i class="far fa-clock me-2"></i><?php echo htmlspecialchars($package['duration']); ?></p>
                                <p class="card-text package-card-description"><?php echo htmlspecialchars(substr($package['description'], 0, 100)); ?>...</p>
                                <a href="package_details.php?package_id=<?php echo $package['package_id']; ?>" class="btn btn-primary mt-auto">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2024 Make My Holiday. All Rights Reserved. | <a href="index.php">Home</a> | <a href="about_us.php">About</a> | <a href="contact_us.php">Contact</a></p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add smooth scrolling to all links
        $("a").on('click', function(event) {
            if (this.hash !== "") {
                event.preventDefault();
                var hash = this.hash;
                $('html, body').animate({
                    scrollTop: $(hash).offset().top
                }, 800, function(){
                    window.location.hash = hash;
                });
            }
        });

        // Add animation to package cards on scroll
        $(window).scroll(function() {
            $('.package-card').each(function(){
                var bottom_of_object = $(this).offset().top + $(this).outerHeight();
                var bottom_of_window = $(window).scrollTop() + $(window).height();
                if( bottom_of_window > bottom_of_object ){
                    $(this).addClass('animate__animated animate__fadeInUp');
                }
            });
        });
    </script>
</body>
</html>