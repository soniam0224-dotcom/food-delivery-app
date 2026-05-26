/**
 * Sample data — matches database/food_delivery.sql
 * Replace with PHP/API responses when you build the backend.
 */
const APP_DATA = {
  categories: [
    { id: 1, name: 'Pizza', icon: '🍕', color: '#ff6b6b' },
    { id: 2, name: 'Burger', icon: '🍔', color: '#f59f00' },
    { id: 3, name: 'Biryani', icon: '🍛', color: '#e67700' },
    { id: 4, name: 'Chinese', icon: '🥡', color: '#d6336c' },
    { id: 5, name: 'Desserts', icon: '🍰', color: '#be4bdb' },
    { id: 6, name: 'Beverages', icon: '🥤', color: '#339af0' },
    { id: 7, name: 'South Indian', icon: '🥘', color: '#51cf66' },
    { id: 8, name: 'North Indian', icon: '🍲', color: '#fd7e14' },
  ],

  restaurants: [
    {
      id: 1,
      name: 'Pizza Palace',
      description: 'Wood-fired pizzas and Italian sides.',
      image: 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600&q=80',
      address: '101 Food Street, Downtown',
      rating: 4.5,
      delivery_time: '25-35 mins',
    },
    {
      id: 2,
      name: 'Burger Hub',
      description: 'Juicy burgers, fries, and shakes.',
      image: 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80',
      address: '22 Grill Lane, Midtown',
      rating: 4.3,
      delivery_time: '20-30 mins',
    },
    {
      id: 3,
      name: 'Spice Garden',
      description: 'Authentic Indian curries and biryanis.',
      image: 'https://images.unsplash.com/photo-1585937421612-70a008296fbe?w=600&q=80',
      address: '7 Spice Road, Old City',
      rating: 4.6,
      delivery_time: '35-45 mins',
    },
    {
      id: 4,
      name: 'Dragon Wok',
      description: 'Noodles, fried rice, and Chinese starters.',
      image: 'https://images.unsplash.com/photo-1563245372-b28a5f06247b?w=600&q=80',
      address: '88 Asia Block, East Side',
      rating: 4.2,
      delivery_time: '30-40 mins',
    },
    {
      id: 5,
      name: 'Sweet Treats',
      description: 'Cakes, ice cream, and desserts.',
      image: 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=600&q=80',
      address: '5 Dessert Plaza, Mall Road',
      rating: 4.4,
      delivery_time: '15-25 mins',
    },
  ],

  foods: [
    { id: 1, restaurant_id: 1, category_id: 1, name: 'Margherita Pizza', description: 'Classic cheese pizza with tomato basil.', price: 249, image: 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=400&q=80', is_veg: 1 },
    { id: 2, restaurant_id: 1, category_id: 1, name: 'Farmhouse Pizza', description: 'Loaded veggies with extra cheese.', price: 349, image: 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=400&q=80', is_veg: 1 },
    { id: 3, restaurant_id: 1, category_id: 1, name: 'Chicken Supreme', description: 'Chicken chunks with peppers and cheese.', price: 399, image: 'https://images.unsplash.com/photo-1604388353085-d22d8c13d3ca?w=400&q=80', is_veg: 0 },
    { id: 4, restaurant_id: 1, category_id: 6, name: 'Cold Coffee', description: 'Chilled creamy coffee.', price: 99, image: 'https://images.unsplash.com/photo-1461022898443-7f62fd473d6f?w=400&q=80', is_veg: 1 },
    { id: 5, restaurant_id: 2, category_id: 2, name: 'Veg Classic Burger', description: 'Crispy patty with fresh veggies.', price: 149, image: 'https://images.unsplash.com/photo-1520072959219-c48d64b3a3a8?w=400&q=80', is_veg: 1 },
    { id: 6, restaurant_id: 2, category_id: 2, name: 'Chicken Crunch Burger', description: 'Spicy chicken patty with mayo.', price: 199, image: 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80', is_veg: 0 },
    { id: 7, restaurant_id: 2, category_id: 2, name: 'Cheese Fries', description: 'Golden fries with melted cheese.', price: 129, image: 'https://images.unsplash.com/photo-1573080496219-b080a9452a0f?w=400&q=80', is_veg: 1 },
    { id: 8, restaurant_id: 2, category_id: 6, name: 'Chocolate Shake', description: 'Thick chocolate milkshake.', price: 119, image: 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400&q=80', is_veg: 1 },
    { id: 9, restaurant_id: 3, category_id: 3, name: 'Chicken Biryani', description: 'Aromatic basmati rice with chicken.', price: 299, image: 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=400&q=80', is_veg: 0 },
    { id: 10, restaurant_id: 3, category_id: 3, name: 'Veg Biryani', description: 'Mixed vegetables with spiced rice.', price: 249, image: 'https://images.unsplash.com/photo-1631452180519-c014fe946b7d?w=400&q=80', is_veg: 1 },
    { id: 11, restaurant_id: 3, category_id: 8, name: 'Paneer Butter Masala', description: 'Creamy paneer curry with naan.', price: 279, image: 'https://images.unsplash.com/photo-1635253099644-aa45c2e03c5e?w=400&q=80', is_veg: 1 },
    { id: 12, restaurant_id: 3, category_id: 8, name: 'Butter Chicken', description: 'Rich tomato-based chicken curry.', price: 329, image: 'https://images.unsplash.com/photo-1603894584371-5a1e2b4b5f8e?w=400&q=80', is_veg: 0 },
    { id: 13, restaurant_id: 4, category_id: 4, name: 'Veg Fried Rice', description: 'Wok-tossed rice with vegetables.', price: 189, image: 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400&q=80', is_veg: 1 },
    { id: 14, restaurant_id: 4, category_id: 4, name: 'Chicken Noodles', description: 'Stir-fried noodles with chicken.', price: 219, image: 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400&q=80', is_veg: 0 },
    { id: 15, restaurant_id: 4, category_id: 4, name: 'Manchurian Dry', description: 'Crispy veg balls in spicy sauce.', price: 199, image: 'https://images.unsplash.com/photo-1525755662778-989d058a1cf0?w=400&q=80', is_veg: 1 },
    { id: 16, restaurant_id: 5, category_id: 5, name: 'Chocolate Brownie', description: 'Warm brownie with chocolate sauce.', price: 149, image: 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=400&q=80', is_veg: 1 },
    { id: 17, restaurant_id: 5, category_id: 5, name: 'Ice Cream Sundae', description: 'Vanilla ice cream with toppings.', price: 129, image: 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=400&q=80', is_veg: 1 },
    { id: 18, restaurant_id: 5, category_id: 6, name: 'Fresh Lime Soda', description: 'Refreshing sweet lime drink.', price: 79, image: 'https://images.unsplash.com/photo-1523672890663-341c9a0814b8?w=400&q=80', is_veg: 1 },
  ],
};

function getRestaurant(id) {
  return APP_DATA.restaurants.find((r) => r.id === Number(id));
}

function getFood(id) {
  return APP_DATA.foods.find((f) => f.id === Number(id));
}

function getCategory(id) {
  return APP_DATA.categories.find((c) => c.id === Number(id));
}

function getFoodsByRestaurant(restaurantId) {
  return APP_DATA.foods.filter((f) => f.restaurant_id === Number(restaurantId));
}

function getFoodsByCategory(categoryId) {
  return APP_DATA.foods.filter((f) => f.category_id === Number(categoryId));
}

function searchFoods(query) {
  const q = query.toLowerCase().trim();
  if (!q) return [];
  return APP_DATA.foods.filter(
    (f) =>
      f.name.toLowerCase().includes(q) ||
      f.description.toLowerCase().includes(q)
  );
}

function searchRestaurants(query) {
  const q = query.toLowerCase().trim();
  if (!q) return APP_DATA.restaurants;
  return APP_DATA.restaurants.filter(
    (r) =>
      r.name.toLowerCase().includes(q) ||
      r.description.toLowerCase().includes(q)
  );
}

function formatPrice(amount) {
  return '₹' + Number(amount).toFixed(0);
}
