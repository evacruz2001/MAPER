function getCart() {
  const cart = localStorage.getItem('cart');
  return cart ? JSON.parse(cart) : [];
}

function getCartProductCount() {
  const cart = JSON.parse(localStorage.getItem('cart')) || [];
  let total = cart.length;

  const cartCount = document.querySelector('.cart-count');
  if (cartCount) {
    cartCount.textContent = total;

    cartCount.style.display = total > 0 ? 'block' : 'none';
  }
}

document.addEventListener('DOMContentLoaded', getCartProductCount);
function saveCart(cart) {
  localStorage.setItem('cart', JSON.stringify(cart));
}

function addToCart(product) {
  let cart = getCart();

  const existing = cart.find(item => item.id === product.id);

  if (isNaN(product.quantity) || product.quantity <= 0) {
    product.quantity = 1;
  }

  if (existing) {
    existing.quantity += Number(product.quantity);
  } else {
    cart.push({
      id: product.id,
      name: product.name,
      price: product.price,
      discount: product.discount || null,
      image: product.image || '',
      category: product.category || '',
      quantity: Number(product.quantity),
    });
  }
  saveCart(cart);
  showCartToast(product.name);
  getCartProductCount();
}

function showCartToast(name) {
  const toast = document.createElement('div');
  toast.textContent = `${name} adicionado ao carrinho!`;
  toast.className = 'cart-toast';
  document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 2500);
}
function removeFromCart(name) {
  let cart = getCart().filter(item => item.name !== name);
  saveCart(cart);
}