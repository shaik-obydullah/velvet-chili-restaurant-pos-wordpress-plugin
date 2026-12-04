# 🍔 Velvet Chili Restaurant POS

![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![WordPress](https://img.shields.io/badge/WordPress-7.2-21759B?logo=wordpress&logoColor=white)
![License](https://img.shields.io/badge/License-GPLv2-orange)
![Version](https://img.shields.io/badge/Version-1.0.0-informational)

Complete restaurant Point of Sale (POS) with inventory, order management, and sales tracking for food businesses.

- **Version:** 1.0.0
- **Requires:** WordPress 6.5+, PHP 8.0+

---

## Description

**Velvet Chili Restaurant POS** is a complete restaurant management solution that helps you streamline your restaurant operations. Manage your menu, process orders, track inventory, handle customers, and generate sales reports — all from your WordPress admin area.

### Key Features

- **Dashboard & Analytics**
  - Real-time overview of business metrics
  - Today's vs Monthly sales comparison
  - Stock value tracking
  - Income and expense monitoring
  - Profit calculation
  - Low-stock and out-of-stock alerts for quick reordering

- **Inventory Management**
  - Categories Management: Organize products into categories with active/inactive status
  - Products Management: Add/edit products with images, category assignment, and status tracking
  - Stock Management: Track stock quantities, costs, and sale prices
  - Stock Adjustments: Manual stock increase/decrease with validation

- **Customer Management**
  - Complete customer database with contact details
  - Status tracking (active/inactive)
  - Customer statistics and filtering

- **Point of Sale (POS) System**
  - Real-time product browsing by categories
  - Multiple order types: Dine-In, Take Away, Pickup
  - Cart management with quantity adjustment
  - Real-time calculation (subtotal, discount, tax, VAT, delivery)
  - Save sales for later completion
  - Customer selection/creation

- **Sales Management**
  - Complete sales history with filtering
  - Invoice generation with customizable templates
  - Print functionality
  - **PDF invoice download** for completed orders
  - **Cancel / refund** completed sales with automatic stock restoration and accounting entries
  - **CSV export** of sales history (with search, date, order type, and status filters)
  - Sales status tracking (saved/completed)

- **Accounting Module**
  - Income and expense tracking
  - Date-based filtering
  - Financial summaries
  - Manual accounting entries
  - **CSV export** of accounting records (with date filters)

- **Roles & Capabilities**
  - Built-in **Restaurant Manager** role with full access
  - Built-in **Restaurant Cashier** role (POS & sales without settings)
  - Per-module capability checks (products, customers, sales, settings)
  - Assign granular access to any WordPress user role

- **Settings & Configuration**
  - Shop information (name, address, phone)
  - Currency settings (symbol, position)
  - Tax and VAT configuration
  - Date format customization

- **Performance & Security**
  - AJAX-powered interface for smooth operation
  - Caching for improved performance
  - Nonce verification and input sanitization

### Perfect For

- Restaurants and cafes
- Food trucks and stalls
- Coffee shops
- Bakeries and patisseries
- Pizza shops and takeaways
- Any food service business
- Small to medium-sized food establishments

## Frequently Asked Questions

**How do I add menu items?**  
Go to **Restaurant POS → Products** in your WordPress admin to add menu items and organize them by categories.

**Can I track inventory?**  
Yes! The plugin includes complete inventory management with stock tracking and automatic low stock alerts. It automatically updates stock levels when sales are completed.

**Does it support different order types?**  
Yes, it supports **dine-in**, **takeaway**, and **pickup** orders with specific options for each type (table numbers for dine-in, addresses for takeaway, etc.).

**Can I print receipts/invoices?**  
Yes, the plugin includes professional receipt and invoice printing for completed orders with customizable shop information. You can print directly from the browser or **download the order as a PDF invoice** directly from the Sales page.

**Can I cancel or refund a sale?**  
Yes. Completed sales include a **Cancel / Refund** option that voids the sale, restores product stock levels, and records the refund as an accounting entry.

**Can I export my sales or accounting data?**  
Yes. Both the **Sales** and **Accounting** pages include CSV export buttons that respect your current filters (date range, search, order type, status, etc.).

**Is customer data stored?**  
Yes, customer information can be stored in the Customer Management section for repeat orders and better service. Customer emails must be unique to avoid duplicates.

**How do I set up taxes and VAT?**  
Go to **Restaurant POS → Settings** to configure tax rates, VAT rates, currency, and other shop settings. You can enable/disable these features as needed.

**Can I save orders for later completion?**  
Yes, you can save orders in the POS and complete them later. Saved orders appear in the "Saved Sales" section and can be loaded, edited, or deleted.

**Is there accounting/financial tracking?**  
Yes, the plugin automatically tracks sales income and creates accounting entries. You can also manually add income/expense entries for other transactions.

**How do I view sales reports?**  
Go to **Restaurant POS → Dashboard** for an overview of today's and monthly sales, income, expenses, and profits. The Sales section provides detailed transaction history.

**Can multiple users access the POS?**  
Yes. Administrators and users with the corresponding `vcrpos_*` capabilities can access the POS. The plugin ships with two built-in roles — **Restaurant Manager** (full access) and **Restaurant Cashier** (POS and sales, without settings) — and you can assign access to any WordPress user role.

**Is the plugin translation-ready?**  
Yes, the plugin is fully translation-ready and includes .pot file for translators. Text domain: `velvet-chili-restaurant-pos`.

---

## Changelog

### 1.0.0

- Initial release.

---

## Privacy Notice

This plugin collects and stores:

- Customer information (name, email, phone, address) entered during orders
- Sales transaction data (products, quantities, prices, totals)
- Inventory data (products, stock levels, costs)
- Accounting records (income, expenses)

All data is stored in the plugin's database tables within your WordPress installation and is not transmitted to external servers. You are responsible for complying with data protection regulations applicable to your region.
