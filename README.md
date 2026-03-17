# 🚀 Advanced POS & Inventory Management System

A professional, real-time Point of Sale (POS) system built with **Laravel 11** and **Livewire v3**. This system is designed for high-speed retail environments, featuring secure financial logging and granular user permissions.

---

## 🛠 Tech Stack
* **Framework:** [Laravel](https://laravel.com/)
* **Frontend (Reactive):** [Livewire](https://livewire.laravel.com/) (SPA-like experience)
* **Security (RBAC):** [Laratrust](https://laratrust.santigarcor.com/) (Roles & Permissions)
* **Database:** MySQL with JSON translation support.
* **Styling:** Bootstrap 5 / Custom CSS.

---

## ✨ Key Features

### 🛒 Real-time POS Interface
* **Barcode Integration:** Instant product fetching via barcode scanner using Livewire's reactive properties.
* **Dynamic Cart:** Add, remove, and update quantities with automatic total price calculation without page reloads.
* **Client Management:** Smart search for existing clients (AJAX-like) or quick selection for walk-in customers.

### 🔐 Security & User Roles
* **RBAC System:** Full integration with Laratrust to manage **Admins, Cashiers, and Managers**.
* **Granular Permissions:** Every action (Create, Update, Delete) is protected by specific middleware and Blade directives.

### 💰 Financial & Data Integrity
* **Cash Vault Logs:** Every transaction is logged into a "Cash Vault" with daily totals and history tracking.
* **Database Transactions:** Uses `DB::transaction` to ensure sales and inventory updates happen simultaneously or not at all (preventing data corruption).
* **Pivot Table History:** Stores product prices at the exact time of sale to maintain accurate historical financial records.

### 🌍 Multi-language Support
* **JSON Translations:** Supports Arabic and English for product names and client data using JSON columns in MySQL.

---

## 📸 Screenshots
> *Tip: Place your screenshots in a folder named `screenshots` and link them here.*
> `![POS Screen](screenshots/pos_main.png)`

---

## 🚀 Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/Mastermohamedsaleh/Pos_System.git](https://github.com/Mastermohamedsaleh/Pos_System.git)
2.**Install dependencies:**
   composer install
   npm install && npm run build
3.**Environment setup:**
   cp .env.example .env
   php artisan key:generate
 4.**Database Migration & Seeding:**
    php artisan migrate --seed
  # This will create roles and default permissions via LaratrustSeeder
  5.**Run the server:**
     php artisan serve
