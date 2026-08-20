<?php
session_start();

include "function.php";
check_login();

include "connection.php";

$user_id = $_SESSION['user']['id'];

$query = "SELECT * FROM properties WHERE user_id = '$user_id' ORDER BY id DESC";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Properties</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include("header.php"); ?>

<div class="my-properties">

    <!-- Page Title -->
    <h2>My Properties</h2>
    <p>Welcome to My Properties</p>


    <!-- Add Property Button -->
    <div class="my-properties-header">

        <h3>My Properties</h3>

        <a href="add-property.php" class="add-property-btn">
            + Add Property
        </a>

    </div>


    <?php if (mysqli_num_rows($result) > 0) { ?>

        <div class="properties-container">

            <?php while ($property = mysqli_fetch_assoc($result)) { ?>

                <div class="property-card">

                    <!-- Property Image -->
                    <div class="property-image">

                        <?php if (!empty($property['image'])) { ?>

                            <img
                                src="uploads/<?php echo htmlspecialchars($property['image']); ?>"
                                alt="Property Image"
                            >

                        <?php } else { ?>

                            <div class="no-image">
                                No Image
                            </div>

                        <?php } ?>

                    </div>


                    <!-- Property Information -->
                    <div class="property-info">

                        <h2>
                            <?php echo htmlspecialchars($property['title']); ?>
                        </h2>

                        <p>
                            <strong>Price:</strong>
                            <?php echo htmlspecialchars($property['price']); ?>
                        </p>

                        <p>
                            <strong>City:</strong>
                            <?php echo htmlspecialchars($property['city']); ?>
                        </p>

                        <p>
                            <strong>Address:</strong>
                            <?php echo htmlspecialchars($property['address']); ?>
                        </p>

                        <p>
                            <strong>Type:</strong>
                            <?php echo htmlspecialchars($property['housing_type']); ?>
                        </p>

                        <p>
                            <strong>Bedrooms:</strong>
                            <?php echo htmlspecialchars($property['bedrooms']); ?>
                        </p>

                        <p>
                            <strong>Area:</strong>
                            <?php echo htmlspecialchars($property['area']); ?> m²
                        </p>

                        <p>
                            <strong>For:</strong>
                            <?php echo htmlspecialchars($property['rent_or_sale']); ?>
                        </p>

                        <p>
                            <strong>Status:</strong>

                            <span class="property-status">
                                <?php echo htmlspecialchars($property['status']); ?>
                            </span>

                        </p>

                    </div>

                </div>

            <?php } ?>

        </div>


    <?php } else { ?>

        <!-- No Properties -->
        <div class="no-properties">

            <h2>You don't have any properties yet.</h2>

            <p>Add your first property to see it here.</p>

            <a href="add-property.php" class="add-property-btn">
                Add Property
            </a>

        </div>
    

    <?php } ?>

</div>

<?php include("footer.php"); ?>

</body>
</html>