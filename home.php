<?php
session_start();
include("connection.php");
include("header.php");

$username = $_SESSION['user']['username'] ?? 'User';
// جلب قيمة البحث لو موجودة
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $searchSafe = mysqli_real_escape_string($con, $search);
    $query = "SELECT * FROM properties 
              WHERE status = 'approved' 
              AND (title LIKE '%$searchSafe%' OR city LIKE '%$searchSafe%' OR address LIKE '%$searchSafe%')
              ORDER BY id DESC";
} else {
    $query = "SELECT * FROM properties WHERE status = 'approved' ORDER BY id DESC";
}

$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakani - Home</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f8fbff;
        }

        .hero {
            text-align: center;
            padding: 100px 20px 60px;
            background-image: linear-gradient(rgba(32,75,107,0.75), rgba(32,75,107,0.85)),
                               url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600');
            background-size: cover;
            background-position: center;
            color: white;
        }

        .hero h1 {
            font-size: 44px;
            margin-bottom: 12px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }

        .hero p {
            font-size: 19px;
            text-shadow: 0 1px 4px rgba(0,0,0,0.3);
            margin-bottom: 30px;
        }

        .search-box {
            display: flex;
            justify-content: center;
            max-width: 550px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .search-box input {
            flex: 1;
            border: none;
            padding: 15px 18px;
            font-size: 16px;
            outline: none;
        }

        .search-box button {
            background-color: #17385a;
            color: white;
            border: none;
            padding: 0 25px;
            font-size: 16px;
            cursor: pointer;
        }

        .search-box button:hover {
            background-color: #12293f;
        }

        .properties {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .properties h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .cards {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .card {
            background-color: white;
            width: 280px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-content {
            padding: 15px;
        }

        .card h3 {
            margin-top: 0;
        }

        .card p {
            color: #666;
        }

        .price {
            background-color: #cbdbe7;
            color: #204b6b;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
            display: inline-block;
        }

        .details {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 15px;
            background-color: #204b6b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .add-property-btn {
    display: block;
    width: fit-content;
    margin: 25px 5% 0 auto;
    background-color: #204b6b;
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 6px;
    font-size: 16px;
}

.add-property-btn:hover {
    background-color: #17385a;
}
    </style>
</head>

<body>

<section class="hero">
    <h1>Welcome, <?php echo htmlspecialchars($username); ?>! 👋</h1>
    <p>Find the perfect home that suits your needs</p>

    <form class="search-box" method="GET" action="home.php">
        <input type="text" name="search" placeholder="Search by city, title, or address..."
               value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
</section>
<a href="add-property.php" class="add-property-btn">+ Add Your Property</a>
<section class="properties">

    <h2><?php echo $search !== '' ? 'Search Results for "'.htmlspecialchars($search).'"' : 'Available Properties'; ?></h2>

    <div class="cards">

        <?php
        if (mysqli_num_rows($result) > 0) {

            while ($property = mysqli_fetch_assoc($result)) {
        ?>

            <div class="card">

                <?php if (!empty($property['image'])) { ?>
                    <img src="uploads/<?php echo htmlspecialchars($property['image']); ?>" alt="Property">
                <?php } ?>

                <div class="card-content">

                    <h3>
                        <?php echo htmlspecialchars($property['title']); ?>
                    </h3>

                    <p>
                        <?php echo htmlspecialchars($property['city']); ?>
                    </p>

                    <p>
                        <?php echo htmlspecialchars($property['housing_type']); ?>
                        |
                        <?php echo htmlspecialchars($property['bedrooms']); ?> Bedrooms
                    </p>

                    <p class="price">
                        <?php echo number_format((float)$property['price'], 2); ?> EGP
                    </p>

                    <a href="property-details.php?id=<?php echo (int)$property['id']; ?>"
                       class="details">
                        View Details
                    </a>

                </div>
            </div>

        <?php
            }

        } else {
            echo "<p>No properties found.</p>";
        }
        ?>

    </div>

</section>

<?php include("footer.php"); ?>

</body>
</html>