
 Access Information
Documentation URL: http://localhost:8000/docs.html
API Base URL: http://localhost:8000/api

Project Structure

app/
 ├── Http/
 │    └── Controllers/Api/
 │         ├── AuthController.php
 │         ├── ProductController.php
 │         ├── CartController.php
 │         ├── OrderController.php
 │         ├── PaymentController.php
 │         └── AdminDashboardController.php
 ├── Http/Middleware/AdminMiddleware.php
 └── Models/
      ├── User.php
      ├── Product.php
      ├── Cart.php
      ├── Order.php
      ├── OrderItem.php
      └── Payment.php
routes/
 └── api.php

🔑 Authentication Routes

| Method | Endpoint        | Description             |
| ------ | --------------- | ----------------------- |
| `POST` | `/api/register` | Register new user       |
| `POST` | `/api/login`    | Login & get token       |
| `POST` | `/api/logout`   | Logout user             |
| `GET`  | `/api/profile`  | Authenticated user info |

🛒 Product Routes

| Method   | Endpoint             | Description         | Auth     |
| -------- | -------------------- | ------------------- | -------- |
| `GET`    | `/api/products`      | List products       | ✅        |
| `GET`    | `/api/products/{id}` | View single product | ✅        |
| `POST`   | `/api/products`      | Create product      | 🔒 Admin |
| `PUT`    | `/api/products/{id}` | Update product      | 🔒 Admin |
| `DELETE` | `/api/products/{id}` | Delete product      | 🔒 Admin |

🛍️ Cart Routes

| Method   | Endpoint                        | Description      | Auth |
| -------- | ------------------------------- | ---------------- | ---- |
| `GET`    | `/api/cart`                     | Get user cart    | ✅    |
| `POST`   | `/api/cart/add`                 | Add item to cart | ✅    |
| `PUT`    | `/api/cart/update`              | Update quantity  | ✅    |
| `DELETE` | `/api/cart/remove/{product_id}` | Remove item      | ✅    |

📦 Orders & Payments

| Method | Endpoint        | Description            | Auth |
| ------ | --------------- | ---------------------- | ---- |
| `POST` | `/api/orders`   | Create order from cart | ✅    |
| `GET`  | `/api/orders`   | List user orders       | ✅    |
| `POST` | `/api/payments` | Mock payment           | ✅    |
| `GET`  | `/api/payments` | View payment history   | ✅    |

🧑‍💼 Admin Endpoints

| Method  | Endpoint                           | Description          | Role  |
| ------- | ---------------------------------- | -------------------- | ----- |
| `GET`   | `/api/admin/orders`                | View all orders      | Admin |
| `PATCH` | `/api/admin/orders/{order}/status` | Update order status  | Admin |
| `GET`   | `/api/admin/dashboard`             | View dashboard stats | Admin |

