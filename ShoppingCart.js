function getCart() {
  const cookie = document.cookie.split('; ').find(row => row.startsWith('cart='));
  if (!cookie) return [];

  try {
    return JSON.parse(decodeURIComponent(cookie.split('=')[1]));
  } catch (e) {
    return [];
  }
}

function setCart(cartArray) {
  const expires = new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toUTCString(); // 30 days
  const cookieValue = encodeURIComponent(JSON.stringify(cartArray));
  document.cookie = `cart=${cookieValue}; expires=${expires}; path=/`;
}

function addToCart(productId) {
  let cart = getCart();
  const index = cart.findIndex(item => item.productId === productId);
  
  if (index !== -1) {
    cart[index].quantity += 1;
  } else {
    cart.push({ productId, quantity: 1 });
  }

  setCart(cart);
  console.log("Cart updated:", cart);
}
