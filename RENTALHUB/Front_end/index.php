<?php
$locations = ["Davao City", "Panabo City", "Tagum City", "Samal", "Digos"];
$categories = [
    ["name" => "Apartment", "img" => "https://i.pinimg.com/1200x/cf/d7/c2/cfd7c2ad3901f2e64a5398ed5bf8c9e9.jpg"],
    ["name" => "Vehicles", "img" => "https://i.pinimg.com/1200x/93/4b/78/934b7828283655f88cf38f609e73831e.jpg"],
    ["name" => "Place", "img" => "https://i.pinimg.com/736x/a6/9c/ba/a69cba9a8d1278eeb48fd1b9fef96ed8.jpg"],
    ["name" => "Equipment", "img" => "https://i.pinimg.com/1200x/d6/db/3e/d6db3e1e08de082f528587f1ae6a3db7.jpg"],
    ["name" => "House", "img" => "https://i.pinimg.com/1200x/7e/c1/8d/7ec18d7890455181311c7da2f54673e7.jpg"]
];

$status_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rentalName = htmlspecialchars($_POST['rentalName']);
    $status_message = "Success! <strong>$rentalName</strong> has been listed.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RENTALHUB | Modern Rentals</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">RENTAL<span class="text-orange">HUB</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto text-center align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#categories">Categories</a></li>
                    <li class="nav-item"><a class="nav-link" href="#rentals">Rentals</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-outline-light px-4 ms-lg-3" href="#">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header id="home" class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Where Comfort Meets Convenience<br>
                <span class="text-orange">Houses, Vehicles, & Equipment</span>
            </h1>
            <p class="lead mb-5">Premium Rentals Without the Hassle.</p>
            
            <form class="search-container mx-auto row g-2 p-3 bg-white shadow rounded">
                <div class="col-md-4"><input type="text" class="form-control" placeholder="Search keyword..."></div>
                <div class="col-md-3">
                    <select class="form-select bg-light">
                        <option selected>Location</option>
                        <?php foreach($locations as $loc): ?>
                            <option value="<?= $loc ?>"><?= $loc ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select bg-light">
                        <option selected>Category</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['name'] ?>"><?= $cat['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2"><button type="submit" class="btn btn-rent w-100">Search</button></div>
            </form>
        </div>
    </header>

    <section id="categories" class="container py-5">
        <div class="section-title text-center mb-5">
            <h6 class="text-orange fw-bold">BROWSE BY TYPE</h6>
            <h2>Search By Category</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="category-card">
                    <div class="category-img"><img src="<?= $cat['img'] ?>" alt="<?= $cat['name'] ?>"></div>
                    <div class="category-content"><h6 class="mb-0"><?= $cat['name'] ?></h6></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

  <!-- <section id="admin-post" class="bg-light py-5">
        <div class="container">
            <div class="card mx-auto shadow border-0 p-4" style="max-width: 600px;">
                <?php if($status_message): ?>
                    <div class="alert alert-success"><?= $status_message ?></div>
                <?php endif; ?>
                <form id="rentalForm" action="index.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Rental Name</label>
                        <input type="text" name="rentalName" id="rentalName" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-rent w-100">Post Listing</button>
                </form>
            </div>
        </div>
    </section> -->
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>