let cartTotal = 0;

function addToCart(productName) {
    // 1. Increase count
    cartTotal++;

    // 2. Update the red badge
    const badge = document.getElementById('cartCount');
    badge.innerText = cartTotal;

    // 3. Simple Alert
    alert(productName + " has been added to your cart!");
}