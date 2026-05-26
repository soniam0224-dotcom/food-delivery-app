/**
 * Cart — stored in localStorage until you connect PHP backend.
 */
const CART_KEY = 'foodie_cart';

function getCart() {
  try {
    return JSON.parse(localStorage.getItem(CART_KEY)) || [];
  } catch {
    return [];
  }
}

function saveCart(cart) {
  localStorage.setItem(CART_KEY, JSON.stringify(cart));
  updateCartBadge();
}

function getCartRestaurantId() {
  const cart = getCart();
  return cart.length ? cart[0].restaurant_id : null;
}

function getCartItemQty(foodId) {
  const item = getCart().find((i) => i.food_id === Number(foodId));
  return item ? item.quantity : 0;
}

function addToCart(foodId) {
  const food = getFood(foodId);
  if (!food) return false;

  let cart = getCart();
  const currentRestaurant = getCartRestaurantId();

  if (currentRestaurant && currentRestaurant !== food.restaurant_id) {
    if (
      !confirm(
        'Your cart has items from another restaurant. Clear cart and add this item?'
      )
    ) {
      return false;
    }
    cart = [];
  }

  const existing = cart.find((i) => i.food_id === food.id);
  if (existing) {
    existing.quantity += 1;
  } else {
    cart.push({
      food_id: food.id,
      restaurant_id: food.restaurant_id,
      quantity: 1,
    });
  }

  saveCart(cart);
  showToast('Added to cart!');
  return true;
}

function updateCartQty(foodId, delta) {
  let cart = getCart();
  const index = cart.findIndex((i) => i.food_id === Number(foodId));
  if (index === -1) return;

  cart[index].quantity += delta;
  if (cart[index].quantity <= 0) {
    cart.splice(index, 1);
  }
  saveCart(cart);
}

function removeFromCart(foodId) {
  const cart = getCart().filter((i) => i.food_id !== Number(foodId));
  saveCart(cart);
}

function clearCart() {
  localStorage.removeItem(CART_KEY);
  updateCartBadge();
}

function getCartCount() {
  return getCart().reduce((sum, i) => sum + i.quantity, 0);
}

function getCartDetails() {
  return getCart().map((item) => {
    const food = getFood(item.food_id);
    const restaurant = getRestaurant(item.restaurant_id);
    return {
      ...item,
      food,
      restaurant,
      lineTotal: food ? food.price * item.quantity : 0,
    };
  });
}

function getCartSubtotal() {
  return getCartDetails().reduce((sum, i) => sum + i.lineTotal, 0);
}

function getDeliveryFee() {
  const sub = getCartSubtotal();
  return sub > 0 ? (sub >= 500 ? 0 : 40) : 0;
}

function getCartTotal() {
  return getCartSubtotal() + getDeliveryFee();
}

function updateCartBadge() {
  const badges = document.querySelectorAll('.cart-count');
  const count = getCartCount();
  badges.forEach((el) => {
    el.textContent = count;
    el.style.display = count > 0 ? 'flex' : 'none';
  });
}

document.addEventListener('DOMContentLoaded', updateCartBadge);
