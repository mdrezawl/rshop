# University Project Report: Rshop - Multi-Vendor E-Commerce Platform

## 1. Project Overview
**Rshop** is a comprehensive, scalable, and feature-rich Multi-Vendor E-Commerce Platform developed using the Laravel PHP framework. The platform provides a robust ecosystem that connects buyers, sellers, affiliates, and resellers in a unified digital marketplace. It is designed to handle the entire lifecycle of e-commerce, from product listing and inventory management to order processing, payments, and commission distribution.

## 2. Technologies Used
- **Backend Framework**: Laravel (Version 10)
- **Programming Language**: PHP (Version 8.1+)
- **Database**: MySQL (Managed via Laravel Eloquent ORM)
- **Authentication**: Laravel Sanctum (for secure API/SPA authentication)
- **Payment Integration**: Stripe API (`stripe/stripe-php`)
- **Media & Storage**: Cloudinary integration (`cloudinary/cloudinary_php`) and local storage
- **PDF Generation**: DOMPDF (`barryvdh/laravel-dompdf`) for invoices and reports
- **Frontend Architecture**: Laravel Blade templating engine, integrated with custom CSS/JS for dynamic UI.

## 3. Core Modules and Features

### 3.1. Customer / Buyer Module
- **Product Discovery**: Search, categorize, and filter products. Includes a comparison feature.
- **Shopping Cart & Checkout**: Seamless cart management, application of promotional coupons, and secure checkout.
- **Order Management**: Order tracking, history, and status updates.
- **User Engagement**: Product reviews, ratings, wishlist management, and live chat with sellers.

### 3.2. Multi-Vendor / Seller System
- **Shop Management**: Sellers can create and customize their own storefronts (shop designs, settings).
- **Product Management**: Sellers can add products with dynamic attributes, variants, tags, and digital files.
- **Subscription Plans**: Different subscription tiers for sellers to manage their limits and capabilities.
- **Financials**: Dashboard for earnings, order management, and automated/manual withdrawal requests.

### 3.3. Affiliate Marketing System
- **Link Tracking**: Affiliates can generate links to track user clicks and conversions.
- **Commission Management**: Automated calculation of commissions based on successful sales from affiliate referrals.
- **Payouts**: System for managing and distributing payouts to affiliate marketers.

### 3.4. Reseller System
- **Reseller Accounts**: Specialized accounts for bulk buyers or dropshippers.
- **Wallet & Invoicing**: Built-in wallet system and customized invoice generation for reseller transactions.

### 3.5. Administrative Control Panel
- **Global Management**: Full control over users, sellers, affiliates, products, categories, and site settings.
- **Marketing Tools**: Configuration of flash sales, promotional popups, hero media, and homepage sections.
- **Support System**: Built-in ticketing system for customer and vendor support.

## 4. System Architecture
The project strictly adheres to the **Model-View-Controller (MVC)** architectural pattern provided by Laravel:
- **Models**: Defines database schemas and relationships (e.g., `User`, `Product`, `Order`, `Seller`, `Affiliate`).
- **Views**: Blade templates representing the UI (e.g., `layouts/seller.blade.php`, `seller/shop_design/index.blade.php`).
- **Controllers**: Handles business logic, input validation, and data routing between models and views (e.g., `VendorController`, `ShopDesignController`).

## 5. Key Database Entities (Models)
The system is built on a highly relational database structure. Key entities include:
- **`User` / `Admin`**: Handles system access and role-based permissions.
- **`Product` / `ProductVariant` / `Category`**: Core catalog entities managing what is being sold.
- **`Order` / `OrderItem` / `Payment`**: Transactional entities tracking purchases and financial data.
- **`Seller` / `SellerSubscription`**: Entities managing vendor profiles and their active plans.
- **`Affiliate` / `AffiliateCommission`**: Entities tracking marketing performance and rewards.
- **`Cart` / `Wishlist` / `Review`**: Entities improving user experience and engagement.

## 6. Conclusion
The Rshop E-Commerce project is a highly capable enterprise-grade application. It demonstrates advanced concepts of web development, including complex database relationships, secure payment processing, multi-user role management, and modular architecture. This project serves as a strong testament to proficiency in modern web application development using the Laravel ecosystem.
