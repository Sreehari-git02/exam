<?php 
session_start();
include 'connect.php';

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Fetch Products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Innathe Store</title>
    <style>
        /* CSS reset and basic styling */
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; margin:0; padding:0; }
        body { background: #f4f4f9; }
        
        /* Navbar */
        .navbar { 
            background: #ffffff; 
            padding: 15px 30px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
            position: sticky; top: 0; z-index: 100;
        }
        .logo { font-size: 24px; font-weight: bold; color: #333; }
        .logo span { color: #e63946; }
        
        .nav-right { display: flex; align-items: center; gap: 20px; }
        
        /* Cart Style */
        .cart-box { cursor: pointer; font-weight: bold; position: relative; }
        .badge {
            background-color: #e63946;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            position: relative;
            top: -2px;
        }

        .logout { color: #333; text-decoration: none; font-weight: 500; border: 1px solid #ddd; padding: 5px 10px; border-radius: 4px; }
        .logout:hover { background: #f8d7da; border-color: #f5c6cb; }
        
        /* Layout */
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); 
            gap: 30px; 
        }
        
        /* Card Style */
        .card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .card img { width: 100%; height: 200px; object-fit: cover; }
        .card-body { padding: 20px; }
        .card h3 { font-size: 18px; margin-bottom: 5px; color: #333; }
        .desc { font-size: 14px; color: #777; margin-bottom: 15px; height: 40px; overflow: hidden; }
        .price-row { display: flex; justify-content: space-between; align-items: center; }
        .price { font-size: 20px; font-weight: bold; color: #2a9d8f; }
        .btn { background: #333; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
        .btn:hover { background: #e63946; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">INNATHE<span>STORE</span></div>
        
        <div class="nav-right">
            <div class="cart-box" onclick="alert('Open Cart Page')">
                🛒 Cart <span id="cartCount" class="badge">0</span>
            </div>

            <span>Hello, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h2 style="margin-bottom: 20px;">Latest Arrivals</h2>

        <div class="grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    
                    <div class="card">
                        <img src="<?php echo $row['image']; ?>" alt="Product Image">
                        
                        <div class="card-body">
                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                            <p class="desc"><?php echo htmlspecialchars($row['description']); ?></p>
                            
                            <div class="price-row">
                                <span class="price">$<?php echo $row['price']; ?></span>
                                <button class="btn" onclick="addToCart()">Add to Cart</button>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <p>No products found.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        let count = 0;
        const badge = document.getElementById('cartCount');

        function addToCart() {
            count++;
            badge.innerText = count;
        }
    </script>

</body>
</html>