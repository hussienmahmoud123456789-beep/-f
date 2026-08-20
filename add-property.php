<?php

session_start();

include("connection.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['add_property'])) {

    $user_id = $_SESSION['user']['id'];

    $title = $_POST['title'];
    $price = $_POST['price'];
    $city = $_POST['city'];
    $address = $_POST['address'];
    $rent_or_sale = $_POST['rent_or_sale'];
    $housing_type = $_POST['housing_type'];
    $bedrooms = $_POST['bedrooms'];
    $area = $_POST['area'];
    $description = $_POST['description'];
    $phone = $_POST['phone'];

    if ($price <= 0) {
        die("Price must be greater than 0");
    }

    if ($area <= 0) {
        die("Area must be greater than 0");
    }

    if ($bedrooms < 0) {
        die("Number of bedrooms cannot be negative");
    }

    if (!preg_match("/^01[0125][0-9]{8}$/", $phone)) {
        die("Invalid Egyptian phone number");
    }

    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    $allowed_types = ['image/jpeg', 'image/png'];

    if (!in_array($_FILES['image']['type'], $allowed_types)) {
        die("Only JPG, JPEG and PNG images are allowed");
    }

    if (move_uploaded_file($image_tmp, "uploads/" . $image_name)) {

        $query = "INSERT INTO properties
        (user_id, title, image, price, city, address, rent_or_sale, housing_type, bedrooms, area, description, phone, status)
        VALUES
        ('$user_id', '$title', '$image_name', '$price', '$city', '$address', '$rent_or_sale', '$housing_type', '$bedrooms', '$area', '$description', '$phone', 'pending')";

        $result = mysqli_query($con, $query);

        if ($result) {
            header("Location: my-properties.php");
            exit;
        } else {
            echo "Error: " . mysqli_error($con);
        }

    } else {

        echo "Image upload failed";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Property</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include("header.php"); ?>

<div class="add-property">

    <div class="property-form">

        <h1>Add Your Property</h1>

        <form method="POST" enctype="multipart/form-data">

            <label>Title</label>

            <input type="text"
                   name="title"
                   placeholder="Enter property title"
                   required>


            <label>Image</label>

            <input type="file"
                   name="image"
                   id="image"
                   accept=".jpg,.jpeg,.png"
                   required>

            <img id="imagePreview"
                 src=""
                 alt="Image Preview"
                 style="display:none; width:200px; margin-top:10px;">


            <label>Price</label>

            <input type="number"
                   name="price"
                   placeholder="Enter price"
                   min="1"
                   required>


            <label>City</label>

            <select name="city" required>

                <option value="">Select City</option>

                <option value="Cairo">Cairo</option>
                <option value="Alexandria">Alexandria</option>
                <option value="Port Said">Port Said</option>
                <option value="Suez">Suez</option>
                <option value="Damietta">Damietta</option>
                <option value="Dakahlia">Dakahlia</option>
                <option value="Sharqia">Sharqia</option>
                <option value="Qalyubia">Qalyubia</option>
                <option value="Kafr El Sheikh">Kafr El Sheikh</option>
                <option value="Gharbia">Gharbia</option>
                <option value="Monufia">Monufia</option>
                <option value="Beheira">Beheira</option>
                <option value="Ismailia">Ismailia</option>
                <option value="Giza">Giza</option>
                <option value="Fayoum">Fayoum</option>
                <option value="Beni Suef">Beni Suef</option>
                <option value="Minya">Minya</option>
                <option value="Assiut">Assiut</option>
                <option value="Sohag">Sohag</option>
                <option value="Qena">Qena</option>
                <option value="Luxor">Luxor</option>
                <option value="Aswan">Aswan</option>
                <option value="Red Sea">Red Sea</option>
                <option value="New Valley">New Valley</option>
                <option value="Matrouh">Matrouh</option>
                <option value="North Sinai">North Sinai</option>
                <option value="South Sinai">South Sinai</option>

            </select>


            <label>Address</label>

            <input type="text"
                   name="address"
                   placeholder="Enter address"
                   required>


            <label>Rent / Sale</label>

            <select name="rent_or_sale" required>

                <option value="">Select</option>
                <option value="Rent">Rent</option>
                <option value="Sale">Sale</option>

            </select>


            <label>Housing Type</label>

            <select name="housing_type" required>

                <option value="">Select Housing Type</option>
                <option value="Apartment">Apartment</option>
                <option value="Room">Room</option>
                <option value="Studio">Studio</option>
                <option value="Villa">Villa</option>

            </select>


            <label>Number of Bedrooms</label>

            <input type="number"
                   name="bedrooms"
                   min="0"
                   placeholder="Number of bedrooms"
                   required>


            <label>Area (m²)</label>

            <input type="number"
                   name="area"
                   placeholder="Enter area"
                   min="1"
                   required>


            <label>Description</label>

            <textarea name="description"
                      placeholder="Describe your property"></textarea>


            <label>Phone Number</label>

            <input type="tel"
                   name="phone"
                   placeholder="Enter Egyptian phone number"
                   pattern="01[0125][0-9]{8}"
                   maxlength="11"
                   required>


            <button type="submit" name="add_property">
                Add Property
            </button>

            <button type="button" id="cancelButton">
                Cancel
            </button>

        </form>

    </div>

</div>


<script>

document.getElementById("image").addEventListener("change", function(event) {

    const imagePreview = document.getElementById("imagePreview");
    const file = event.target.files[0];

    if (file) {
        imagePreview.src = URL.createObjectURL(file);
        imagePreview.style.display = "block";
    } else {
        imagePreview.style.display = "none";
    }

});


document.getElementById("cancelButton").addEventListener("click", function() {

    document.querySelector(".property-form form").reset();

    document.getElementById("imagePreview").src = "";
    document.getElementById("imagePreview").style.display = "none";

});

</script>


<?php include("footer.php"); ?>

</body>

</html>