// Folders structure:
// Matar/
// ├── index.html                    --- Landing page
// ├── home.php                      --- Main store page (HTML+CSS+PHP together per user request for single page files)
// ├── products.php
// ├── cart.php
// ├── checkout.php
// ├── login.php
// ├── logout.php
// ├── register.php
// ├── profile.php
// ├── orders.php
// ├── cart-add.php
// ├── cart-update.php
// ├── cart-remove.php
// ├── checkout-process.php
// ├── database/
// │   └── matar.sql                 --- Database schema + seed data
// ├── core/
// │   ├── init.php                  --- Bootstrap (DB, helpers, $baseUrl)
// │   ├── classes/
// │   │   ├── Database.php          --- PDO connection singleton
// │   │   ├── User.php              --- Auth & user CRUD
// │   │   ├── Product.php           --- Products CRUD + search
// │   │   ├── Category.php          --- Categories
// │   │   ├── Cart.php              --- Cart per user
// │   │   └── Order.php             --- Orders & order items
// │   └── includes/
// │       ├── header.php            --- Header HTML
// │       └── footer.php            --- Footer HTML
// ├── uploads/
// │   └── products/                 --- Put product images here
// └── assets/
//     ├── css/
//     │   ├── main.css              --- Global styles
//     │   └── responsive.css        --- Mobile & tablet @media
//     ├── js/
//     │   └── main.js               --- Shared JS for store pages
//     └── images/                   --- Other images/icons