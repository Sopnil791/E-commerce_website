<?php
session_start();


$isLoggedIn = false;
if (isset($_SESSION['user'])) {
    $isLoggedIn = true;
} elseif (isset($_COOKIE['remember']) && $_COOKIE['remember'] == "yes" && isset($_COOKIE['user_email'])) {
    $_SESSION['user'] = $_COOKIE['user_email'];
    $isLoggedIn = true;
}


if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];


$products = [
  ["id" => 1, "name" => "Besus Powerbank", "price" => 3000, "image"=> "Photos/powerbank.jpeg", "desc" => "High-capacity 10000mAh powerbank."],
  ["id" => 2, "name" => "OnePlus Headphone", "price" => 2400, "image" => "Photos/headphone.jpeg", "desc" => "Noise-canceling over-ear headphones."],
  ["id" => 3, "name" => "Smart Watch", "price" => 5000, "image" => "Photos/watch.jpeg", "desc" => "Fitness tracker with heart rate monitor."],
  ["id" => 4, "name" => "Gaming Mouse", "price" => 1500, "image" => "Photos/mouse.jpeg", "desc" => "High precision gaming mouse with RGB."],
  ["id" => 5, "name" => "Wireless Keyboard", "price" => 2200, "image" => "Photos/keyboard.jpeg", "desc" => "Slim wireless keyboard with ergonomic design."],
  ["id" => 6, "name" => "Bluetooth Speaker", "price" => 3500, "image" => "Photos/speaker.jpeg", "desc" => "Portable speaker with deep bass and clear sound."],
  ["id" => 7, "name" => "DSLR Camera", "price" => 35000, "image" => "Photos/camera.jpeg", "desc" => "Professional DSLR camera with 24MP lens."],
  ["id" => 8, "name" => "MacBook Air", "price" => 120000, "image" => "Photos/macbook.jpeg", "desc" => "Lightweight laptop with powerful performance."],
  ["id" => 9, "name" => "iPhone 14", "price" => 95000, "image" => "Photos/iphone.jpeg", "desc" => "Latest Apple iPhone with A16 Bionic chip."],
  ["id" => 10, "name" => "Samsung Galaxy S23", "price" => 88000, "image" => "Photos/samsung.jpeg", "desc" => "Flagship Android smartphone with advanced camera."],
];


if (isset($_POST['action'])) {
    if ($_POST['action'] === "add_to_cart") {
        $_SESSION['cart'][] = [
            'name'=>$_POST['product_name'],
            'price'=>$_POST['product_price'],
            'image'=>$_POST['product_image'],
            'desc'=>$_POST['product_desc']
        ];
        echo json_encode(["status"=>"success", "message"=>$_POST['product_name']." added to cart!", "cartCount"=>count($_SESSION['cart'])]);
        exit;
    }

    if ($_POST['action'] === "search") {
        $search = trim($_POST['search']);
        $filtered = [];
        foreach ($products as $p) {
            if (stripos($p["name"], $search) !== false) $filtered[] = $p;
        }
        echo json_encode(["status"=>"success", "products"=>$filtered]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EasyBuy - Home</title>
<link rel="stylesheet" href="../View/home.css">
</head>
<body>

<header>
  <h1>EasyBuy</h1>
  <div class="search-bar">
    <input type="text" id="searchInput" placeholder="Search products...">
    <button onclick="searchProducts()">Search</button>
  </div>
  <div style="display:flex; gap:10px; align-items:center;">
    <a href="../model/cart.php">🛒 Cart (<span id="cartCount"><?= count($_SESSION['cart']) ?></span>)</a>
    
    
        <a href="../Controlllers/profile.php">👤 Profile</a>

        <a href="../Controlllers/logout.php">🚪 Logout</a>
    
  </div>
</header>

<div id="messages"></div>
<div class="hero">Welcome to EasyBuy</div>

<section id="productList" class="products">
<?php foreach ($products as $product): ?>
  <div class="product-card">
    <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
    <h3><?= $product['name'] ?></h3>
    <p><?= $product['desc'] ?></p>
    <p><strong><?= $product['price'] ?> tk</strong></p>
    <div class="card-buttons">
      <button onclick="addToCart('<?= $product['name'] ?>','<?= $product['price'] ?>','<?= $product['image'] ?>','<?= $product['desc'] ?>')">Add to Cart</button>
      <button onclick="alert('Viewing details for <?= $product['name'] ?>')">View Details</button>
    </div>
  </div>
<?php endforeach; ?>
</section>

<footer>Thank You For Visiting Us. Happy shopping.</footer>

<script>
function showMessage(type, text) {
  document.getElementById("messages").innerHTML = `<p class="msg ${type}">${text}</p>`;
  setTimeout(()=>{document.getElementById("messages").innerHTML="";},3000);
}

function addToCart(name, price, image, desc) {
  const formData = new FormData();
  formData.append("action", "add_to_cart");
  formData.append("product_name", name);
  formData.append("product_price", price);
  formData.append("product_image", image);
  formData.append("product_desc", desc);

  fetch("", { method:"POST", body:formData })
    .then(res => res.json())
    .then(data => {
      if (data.status==="success") {
        showMessage("success", data.message);
        document.getElementById("cartCount").innerText = data.cartCount;
      }
    });
}

function searchProducts() {
  let search = document.getElementById("searchInput").value.trim();
  const formData = new FormData();
  formData.append("action", "search");
  formData.append("search", search);

  fetch("", { method:"POST", body:formData })
    .then(res => res.json())
    .then(data => {
      if (data.products) {
        let html="";
        if (data.products.length===0) {
          html = "<p class='msg error'>No products found</p>";
        } else {
          data.products.forEach(p => {
            html += `
              <div class="product-card">
                <img src="${p.image}" alt="${p.name}">
                <h3>${p.name}</h3>
                <p>${p.desc}</p>
                <p><strong>${p.price} tk</strong></p>
                <div class="card-buttons">
                  <button onclick="addToCart('${p.name}','${p.price}','${p.image}','${p.desc}')">Add to Cart</button>
                  <button onclick="alert('Viewing details for ${p.name}')">View Details</button>
                </div>
              </div>`;
          });
        }
        document.getElementById("productList").innerHTML = html;
      }
    });
}
</script>

</body>
</html>
