<?php
session_start();
include("connection.php");

if (!isset($_GET['id'])) {
    echo "Property not found";
    exit;
}

$id = intval($_GET['id']);

$query = "SELECT properties.*, users.username, users.email
FROM properties
JOIN users ON properties.user_id = users.id
WHERE properties.id = '$id'
AND properties.status = 'approved'";

$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Property not found";
    exit;
}

$property = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $property['title']; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("header.php"); ?>

<div class="property-details">
    <div class="property-details-card">
        <div class="property-image">
            <img src="uploads/<?php echo $property['image']; ?>" alt="Property Image">
        </div>

        <div class="property-info">
            <h1><?php echo $property['title']; ?></h1>
            <h2><?php echo $property['price']; ?> EGP</h2>

            <p><strong>City:</strong> <?php echo $property['city']; ?></p>
            <p><strong>Address:</strong> <?php echo $property['address']; ?></p>
            <p><strong>Rent / Sale:</strong> <?php echo $property['rent_or_sale']; ?></p>
            <p><strong>Property Type:</strong> <?php echo $property['housing_type']; ?></p>
            <p><strong>Bedrooms:</strong> <?php echo $property['bedrooms']; ?></p>
            <p><strong>Area:</strong> <?php echo $property['area']; ?> m²</p>

            <div class="property-description">
                <h3>Description</h3>
                <p><?php echo $property['description']; ?></p>
            </div>

            <div class="property-contact">
                <h3>Contact Information</h3>
                <p><strong>Name:</strong> <?php echo $property['username']; ?></p>
                <p><strong>Email:</strong> <?php echo $property['email']; ?></p>
                <p><strong>Phone:</strong> <?php echo $property['phone']; ?></p>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>