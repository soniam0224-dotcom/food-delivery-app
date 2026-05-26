# Foodie — Food Delivery Website

A simple food delivery web app (Zomato / Swiggy style) built with **HTML**, **CSS**, and **JavaScript**.  
Student project — no framework, easy to read and extend.

---

## What's in this repo

| Folder | Description |
|--------|-------------|
| **`website/`** | Main site — open this in a browser (HTML only) |
| **`food-delivery-app/`** | Same UI with PHP pages + MySQL schema (for backend later) |

For GitHub demo or quick preview, use **`website/`**.

---

## How to open the website

### Method 1: Open in browser (easiest)

1. Download or clone this repo from GitHub.
2. Go to the **`website`** folder.
3. Double-click **`index.html`** (or right-click → Open with → Chrome / Firefox / Edge).

> **Note:** Some browsers block certain features when opening files directly (`file://`). If something looks broken, use **Method 2** below.

---

### Method 2: Local server (recommended)

You need **Python** installed (most Mac/Linux systems have it).

1. Open a terminal in the **`website`** folder:

   ```bash
   cd website
   ```

2. Start a simple server:

   ```bash
   python3 -m http.server 8080
   ```

   On Windows, if `python3` does not work, try:

   ```bash
   python -m http.server 8080
   ```

3. Open your browser and go to:

   ```
   http://localhost:8080
   ```

4. Stop the server with `Ctrl + C` in the terminal.

---

### Method 3: VS Code Live Server

1. Install the **Live Server** extension in VS Code / Cursor.
2. Open the **`website`** folder in the editor.
3. Right-click **`index.html`** → **Open with Live Server**.

---

### Method 4: Host on GitHub Pages (free public link)

1. Push this repo to GitHub.
2. Go to **Settings** → **Pages**.
3. Under **Build and deployment** → **Source**, choose **Deploy from a branch**.
4. Branch: **`main`** (or `master`), folder: **`/website`** (if your site is only in `website/`)  
   - If GitHub Pages does not allow a subfolder, move the contents of `website/` to the repo root, or use a `docs/` folder and set that as the source.
5. Save. After a minute, your site will be at:

   ```
   https://YOUR_USERNAME.github.io/YOUR_REPO_NAME/
   ```

**Tip:** For GitHub Pages with the `website` folder only, you can either:
- Put everything inside `website/` at the **root** of the repo, or  
- Set **root** `/` as the Pages folder and move `index.html` to the repo root.

---

## Try the app

1. **Home** — browse categories and restaurants.
2. Click a restaurant → **Menu** → click **ADD** on food items.
3. Open **Cart** (🛒 icon) → **Checkout**.
4. **Register** or **Login** (any email/password works — stored in your browser only).
5. Place an order → check **Orders** in the menu.

Cart and login use **localStorage** in the browser (demo only, not a real server).

---

## Requirements

- A modern web browser (Chrome, Firefox, Edge, Safari).
- **Internet connection** for food images (loaded from Unsplash).
- No Node.js, PHP, or database needed for the **`website`** folder.

---

## Tech stack

- HTML5  
- CSS3 (responsive layout)  
- Vanilla JavaScript  
- Optional: PHP + MySQL in `food-delivery-app/` when you add a backend  

---

## Project structure (`website/`)

```
website/
├── index.html          # Home page
├── restaurants.html    # Restaurant list
├── menu.html           # Restaurant menu
├── cart.html           # Shopping cart
├── checkout.html       # Checkout
├── login.html
├── register.html
├── orders.html
├── profile.html
├── css/
│   └── style.css
└── js/
    ├── data.js         # Sample restaurants & food
    ├── cart.js         # Cart logic
    ├── app.js          # Login & orders
    └── layout.js       # Header & footer
```

---

## PHP version (optional)

The **`food-delivery-app/`** folder uses PHP and includes:

- `database/food_delivery.sql` — import in phpMyAdmin (XAMPP)
- Run via XAMPP: copy the folder to `htdocs` and open  
  `http://localhost/food-delivery-app/`

---

## Author

Student project — feel free to use and modify for learning.

---

## License

MIT (or use your college’s required license if applicable).
# food-delivery-app
# food-delivery-app
