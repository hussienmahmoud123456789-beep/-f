<?php 
session_start(); 
require_once 'connection.php'; 
$conn = $con;  

$user_id = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null; 

if (!$user_id) { 
    header("Location: login.php"); 
    exit(); 
} 

$role = $_SESSION['role'] ?? $_SESSION['user']['role'] ?? null; 

if ($role !== 'admin' && $role != 6) { 
    http_response_code(403); 
    die("Access Denied: You do not have admin permissions."); 
} 

if (empty($_SESSION['csrf_token'])) { 
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); 
} 

if ($_SERVER['REQUEST_METHOD'] === 'POST') { 

    $csrf_token = $_POST['csrf_token'] ?? ''; 

    if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) { 
        http_response_code(403); 
        die("Invalid request token"); 
    } 

    $property_id = filter_input(INPUT_POST, 'property_id', FILTER_VALIDATE_INT); 
    $action = $_POST['action'] ?? ''; 

    if (!$property_id || !in_array($action, ['approve', 'reject'], true)) { 
        die("Invalid request parameters"); 
    } 

    $new_status = ($action === 'approve') ? 'approved' : 'rejected'; 

    $stmt = $conn->prepare(
        "UPDATE properties SET status = ? WHERE id = ? AND status = 'pending'"
    ); 

    $stmt->bind_param("si", $new_status, $property_id); 
    $stmt->execute(); 
    $stmt->close(); 

    header("Location: admin.php"); 
    exit(); 
} 

$sql = "SELECT p.*, u.username AS owner_name, u.email AS owner_email 
        FROM properties p 
        LEFT JOIN users u ON p.user_id = u.id 
        WHERE p.status = 'pending' 
        ORDER BY p.id DESC"; 

$result = $conn->query($sql); 

if (!$result) { 
    die("Database error: " . htmlspecialchars($conn->error)); 
} 
?> 

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Admin Dashboard - Sakani</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f6fa;
            color: #222;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: #204b6b;
            color: white;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 22px;
        }

        .logout {
            color: white;
            text-decoration: none;
            background-color: #dc2626;
            padding: 9px 15px;
            border-radius: 6px;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            flex: 1;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #666;
        }

        .properties {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .property-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .property-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background-color: #ddd;
        }

        .no-image {
            height: 220px;
            background-color: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
        }

        .property-content {
            padding: 20px;
        }

        .property-content h3 {
            margin-bottom: 10px;
            font-size: 21px;
        }

        .price {
            color: #2563eb;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .info {
            color: #555;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .owner {
            background-color: #f3f4f6;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 14px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .approve {
            background-color: #16a34a;
        }

        .reject {
            background-color: #dc2626;
        }

        .empty {
            background-color: white;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            color: #666;
        }

        footer {
            margin-top: auto;
        }

    </style>

</head>

<body>

    <div class="navbar">

        <h2>Admin Dashboard</h2>

        <a href="logout.php" class="logout">
            Logout
        </a>

    </div>


    <div class="container">

        <div class="page-title">

            <h1>Pending Properties</h1>

            <p>
                Review properties before they appear on the website.
            </p>

        </div>


        <?php if ($result->num_rows > 0): ?>

            <div class="properties">

                <?php while ($property = $result->fetch_assoc()): ?>

                    <div class="property-card">

                        <?php if (!empty($property['image'])): ?>

                            <img 
                                src="uploads/<?= htmlspecialchars($property['image']) ?>" 
                                class="property-image" 
                                alt="Property Image"
                            >

                        <?php else: ?>

                            <div class="no-image">
                                No Image
                            </div>

                        <?php endif; ?>


                        <div class="property-content">

                            <h3>
                                <?= htmlspecialchars($property['title'] ?? 'Untitled Property') ?>
                            </h3>


                            <div class="price">

                                <?= number_format((float)($property['price'] ?? 0)) ?> EGP

                            </div>


                            <div class="info">

                                <div>
                                    <strong>City:</strong>
                                    <?= htmlspecialchars($property['city'] ?? 'N/A') ?>
                                </div>

                                <div>
                                    <strong>Address:</strong>
                                    <?= htmlspecialchars($property['address'] ?? 'N/A') ?>
                                </div>

                                <div>
                                    <strong>Type:</strong>
                                    <?= htmlspecialchars(
                                        $property['property_type'] ?? 
                                        $property['housing_type'] ?? 
                                        'N/A'
                                    ) ?>
                                </div>

                                <div>
                                    <strong>Rent / Sale:</strong>
                                    <?= htmlspecialchars($property['rent_or_sale'] ?? 'N/A') ?>
                                </div>

                                <div>
                                    <strong>Bedrooms:</strong>
                                    <?= htmlspecialchars($property['bedrooms'] ?? 'N/A') ?>
                                </div>

                                <div>
                                    <strong>Area:</strong>
                                    <?= htmlspecialchars($property['area'] ?? 'N/A') ?>
                                </div>

                            </div>


                            <div class="owner">

                                <strong>Owner:</strong>
                                <?= htmlspecialchars($property['owner_name'] ?? 'Unknown') ?>

                                <br>

                                <strong>Email:</strong>
                                <?= htmlspecialchars($property['owner_email'] ?? 'N/A') ?>

                                <br>

                                <strong>Phone:</strong>
                                <?= htmlspecialchars($property['phone'] ?? 'N/A') ?>

                            </div>


                            <div class="buttons">

                                <form 
                                    method="POST" 
                                    style="display:inline" 
                                    onsubmit="return confirm('Approve this property?');"
                                >

                                    <input 
                                        type="hidden" 
                                        name="csrf_token" 
                                        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                                    >

                                    <input 
                                        type="hidden" 
                                        name="property_id" 
                                        value="<?= (int)$property['id'] ?>"
                                    >

                                    <input 
                                        type="hidden" 
                                        name="action" 
                                        value="approve"
                                    >

                                    <button type="submit" class="btn approve">
                                        Approve
                                    </button>

                                </form>


                                <form 
                                    method="POST" 
                                    style="display:inline" 
                                    onsubmit="return confirm('Reject this property?');"
                                >

                                    <input 
                                        type="hidden" 
                                        name="csrf_token" 
                                        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                                    >

                                    <input 
                                        type="hidden" 
                                        name="property_id" 
                                        value="<?= (int)$property['id'] ?>"
                                    >

                                    <input 
                                        type="hidden" 
                                        name="action" 
                                        value="reject"
                                    >

                                    <button type="submit" class="btn reject">
                                        Reject
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <div class="empty">

                <h2>No Pending Properties</h2>

                <p>
                    There are currently no properties waiting for review.
                </p>

            </div>

        <?php endif; ?>

    </div>


    <?php include("footer.php"); ?>

</body>

</html>