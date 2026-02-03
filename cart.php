<?php
session_start();
include "db.php";

// Agar user login hai to uska id lo, warna guest ke liye 0
$user_id = $_SESSION['user_id'] ?? 0;

// Cart items ko database se nikaalo
$cart = [];
$sql = "SELECT c.product_id, c.quantity, p.name, p.price, p.image 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $cart[] = [
            'id' => $row['product_id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'image' => $row['image'], // image ka full path db se lena hai
            'quantity' => $row['quantity']
        ];
    }
}

// Agar DB khali hai to session fallback use karo
if (empty($cart) && !empty($_SESSION['cart'])) {
    $cart = $_SESSION['cart'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Cart</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* tumhara pura CSS jaisa hai waise hi rehne diya */
    .fade-price { transition: all 0.4s ease-in-out; }
    .price-update { animation: priceFade 0.5s ease-in-out; }
    @keyframes priceFade { 0% { opacity: 0; transform: scale(0.9); } 100% { opacity: 1; transform: scale(1); } }
    .btn-animate { transition: transform 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease, opacity 0.25s ease; }
    .btn-animate:hover { transform: scale(1.08); box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2); }
    .btn-animate:active { transform: scale(0.95); opacity: 0.9; box-shadow: 0 2px 8px rgba(0,0,0,0.3); }
    .cart-row:hover { background-color: rgba(55, 65, 81, 0.6); transition: background-color 0.3s ease; }
    .checkout-btn:hover { box-shadow: 0 0 25px rgba(255, 195, 0, 0.8); transform: scale(1.03); }
    .product-image { transition: transform 0.35s ease-in-out, box-shadow 0.35s ease-in-out; }
    .product-image:hover { transform: scale(1.1) rotate(-2deg); box-shadow: 0 0 25px rgba(0, 255, 200, 0.5); }
    .qty-btn { transition: all 0.25s ease; }
    .qty-btn:hover { background-color: #4f46e5; color: white; transform: scale(1.1); }
    .remove-btn:hover { background-color: #dc2626; color: white; transform: scale(1.08); box-shadow: 0 0 10px rgba(255,0,0,0.5); }
  </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">

  <!-- Navbar -->
  <div class="bg-gray-800 shadow-md p-4 flex justify-between items-center sticky top-0 z-10">
    <h1 class="text-2xl font-bold text-white flex items-center gap-2">🛒 My Cart</h1>
    <a href="index.php" class="px-5 py-2 bg-yellow-500 text-gray-900 rounded-lg font-medium btn-animate hover:bg-yellow-600 transition">Continue Shopping</a>
  </div>

  <div class="max-w-8xl mx-auto mt-10 flex flex-col lg:flex-row gap-6 px-4">

    <!-- Cart Items Section -->
    <div class="flex-[1.2] flex flex-col gap-4 bg-gray-800 rounded-2xl shadow-2xl p-6">
      <?php if (empty($cart)): ?>
        <div class="flex flex-col items-center py-16">
          <img src="images/empty-cart.png" alt="Empty Cart" class="w-40 h-40 mb-6 opacity-60">
          <p class="text-center text-gray-400 text-lg">Your cart is empty. Add some products to get started!</p>
        </div>
      <?php else: ?>
        <table class="w-full border-collapse rounded-lg overflow-hidden">
          <thead>
            <tr class="bg-gray-700 text-white">
              <th class="p-3 text-left">Image</th>
              <th class="p-3 text-left">Product</th>
              <th class="p-3 text-left">Price</th>
              <th class="p-3 text-center">Quantity</th>
              <th class="p-3 text-left">Total</th>
              <th class="p-3 text-center">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-600">
            <?php 
            $grandTotal = 0;
            foreach ($cart as $item): 
              $total = $item['price'] * $item['quantity'];
              $grandTotal += $total;
            ?>
            <tr class="cart-row transition duration-300 ease-in-out">
              <td class="p-3">
                <img src="<?= htmlspecialchars($item['image']) ?>" 
                     alt="<?= htmlspecialchars($item['name']) ?>" 
                     class="w-40 h-28 object-cover rounded-lg shadow-lg product-image">
              </td>
              <td class="p-3 font-semibold text-gray-200"><?= htmlspecialchars($item['name']) ?></td>
              <td class="p-3 text-gray-300 fade-price price-update">₹<?= number_format($item['price']) ?></td>
              <td class="p-3 text-center">
                <div class="inline-flex items-center border rounded-lg overflow-hidden border-gray-600">
                  <button onclick="updateQuantity(<?= $item['id'] ?>, -1)" class="px-3 py-1 bg-gray-700 hover:bg-gray-600 qty-btn">-</button>
                  <span class="px-4 font-medium fade-price price-update"><?= $item['quantity'] ?></span>
                  <button onclick="updateQuantity(<?= $item['id'] ?>, 1)" class="px-3 py-1 bg-gray-700 hover:bg-gray-600 qty-btn">+</button>
                </div>
              </td>
              <td class="p-3 text-teal-400 font-semibold fade-price price-update">₹<?= number_format($total) ?></td>
              <td class="p-3 text-center">
                <button onclick="removeFromCart(<?= $item['id'] ?>)" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow-lg remove-btn transition">Remove</button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <!-- Price Summary Section -->
    <?php if (!empty($cart)): ?>
    <div class="w-full lg:w-80 bg-gray-800 rounded-2xl shadow-2xl p-6 h-fit flex flex-col gap-4">
      <h2 class="text-lg font-semibold text-gray-200 border-b border-gray-600 pb-3 mb-4">PRICE DETAILS</h2>
      <div class="flex justify-between text-gray-300">
        <span>Price (<?= count($cart) ?> items)</span>
        <span class="fade-price price-update">₹<?= number_format($grandTotal) ?></span>
      </div>
      <div class="flex justify-between text-green-400">
        <span>Delivery Charges</span>
        <span>FREE</span>
      </div>
      <div class="border-t border-gray-600 pt-3 mt-3 flex justify-between font-semibold text-gray-100 text-lg fade-price price-update">
        <span>Total Amount</span>
        <span>₹<?= number_format($grandTotal) ?></span>
      </div>
      <button class="checkout-btn mt-6 w-full py-3 bg-gradient-to-r from-orange-500 to-yellow-500 text-gray-900 rounded-lg text-lg font-semibold shadow-lg btn-animate transition">PLACE ORDER</button>
    </div>
    <?php endif; ?>

  </div>

<script>
function updateQuantity(id, change) {
  fetch('update_cart.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + id + '&change=' + change
  })
  .then(res => res.json())
  .then(() => location.reload());
}

function removeFromCart(id) {
  fetch('remove_from_cart.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + id
  })
  .then(res => res.json())
  .then(() => location.reload());
}
</script>
</body>
</html>
