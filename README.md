# Online Shopping System

Welcome to the **Online Shopping System** project. This is a comprehensive e-commerce platform built with PHP and MySQL. It features a complete user-facing storefront for browsing and purchasing products, as well as an advanced administrative dashboard for managing the store catalog, users, and orders.

## Functionality

### User Features
*   **Product Browsing & Filtering**: Browse products with ease. Users can filter items by Categories (Electronics, Ladies Wear, Mens Wear, Kids Wear, Furnitures, Home Appliances, Electronic Gadgets) and Brands (HP, Samsung, Apple, Motorola, LG, Cloth Brand).
*   **Search**: A robust keyword-based search functionality to find specific products.
*   **Shopping Cart**: Full-featured shopping cart system. Users can add, remove, and update quantities. The cart supports both logged-in users and guest users (tracked via IP address).
*   **Checkout & Payment**: Streamlined checkout process that calculates totals and supports payment gateways (like PayPal) or direct order placement.
*   **User Accounts**: Registration and login features. Logged-in users can maintain a persistent cart and view their order history.
*   **Newsletter Subscription**: Users can subscribe to the store's email newsletter.

### Admin Features
*   **Advanced Admin Dashboard**: A secure portal (`/admin`) dedicated to store management.
*   **Inventory Management**: Add, update, and remove products, categories, and brands from the catalog.
*   **Order Management**: View and process customer orders.
*   **User Management**: Monitor and manage customer accounts.

---

## API Endpoints (`action.php` & `homeaction.php`)

The application powers its dynamic front-end using AJAX calls directed primarily to `action.php` and `homeaction.php`. Below are the key POST operations handled by these files:

### Product & Navigation Retrieval
*   `category` / `categoryhome`: Retrieves the list of categories and counts of items within them, used to generate sidebars and navigation menus.
*   `brand`: Fetches available brands and the number of corresponding products.
*   `page`: Returns pagination controls for the product grid based on total items.
*   `getProduct` / `getProducthome` / `gethomeProduct`: Fetches product details necessary to populate the grid or specific highlighted areas on the homepage. Supports pagination offsets.
*   `get_seleted_Category`: Filters the product catalog to return items belonging to a specific category ID.
*   `selectBrand`: Filters the product catalog to return items matching a specific brand ID.
*   `search`: Returns a queried list of products matching the provided keyword.

### Cart Operations
*   `addToCart`: Adds a selected product (via `proId`) to the user's cart. Handles session logic for logged-in users and IP-based tracking for guests.
*   `count_item`: Returns the total number of items currently in the active cart.
*   `Common` / `getCartItem`: Provides a summary of cart items, commonly used to populate a dropdown widget in the navigation bar.
*   `checkOutDetails`: Returns the full breakdown of cart items, prices, quantities, and sub-totals for the checkout review page.
*   `removeItemFromCart`: Removes a specific item from the cart using its reference ID (`rid`).
*   `updateCartItem`: Updates the quantity of a specific cart item (`update_id`).

---

## Database Schema Representation

The active database (typically named `onlineshop` or `ecommerece`) is modeled with the following key tables:

*   **`admin_info`**: Stores credentials for backend administrators.
    *   *Columns*: `admin_id`, `admin_name`, `admin_email`, `admin_password`
*   **`brands`**: Catalog of available brands.
    *   *Columns*: `brand_id`, `brand_title`
*   **`cart`**: Temporary storage for items pending checkout. Maps items to either a `user_id` or an `ip_add` for guests.
    *   *Columns*: `id`, `p_id`, `ip_add`, `user_id`, `qty`
*   **`categories`**: Catalog of product categories.
    *   *Columns*: `cat_id`, `cat_title`
*   **`email_info`**: Stores email addresses for newsletter subscribers.
    *   *Columns*: `email_id`, `email`
*   **`logs`**: Audit log for tracking significant user actions.
    *   *Columns*: `id`, `user_id`, `action`, `date`
*   **`orders`**: Records core transaction summaries, linking a user to an order status and transaction ID.
    *   *Columns*: `order_id`, `user_id`, `product_id`, `qty`, `trx_id`, `p_status`
*   **`orders_info`**: Stores the extensive billing, shipping, and payment information supplied during checkout.
    *   *Columns*: `order_id`, `user_id`, `f_name`, `email`, `address`, `city`, `state`, `zip`, `cardname`, `cardnumber`, `expdate`, `prod_count`, `total_amt`, `cvv`
*   **`order_products`**: Normalizes the relationship between a single order and its multiple associated products and their quantities.
    *   *Columns*: `order_pro_id`, `order_id`, `product_id`, `qty`, `amt`
*   **`products`**: The main product inventory, holding prices, descriptions, imagery, and relations to brands/categories.
    *   *Columns*: `product_id`, `product_cat`, `product_brand`, `product_title`, `product_price`, `product_desc`, `product_image`, `product_keywords`
*   **`user_info`**: Details for registered customers.
    *   *Columns*: `user_id`, `first_name`, `last_name`, `email`, `password`, `mobile`, `address1`, `address2`
*   **`user_info_backup`**: An archival table automatically populated via a MySQL `AFTER INSERT` trigger on the `user_info` table to keep backups of registered users.
