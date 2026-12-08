<?php

session_start();

// Configuration
require_once 'app/config/config.php';
require_once 'app/config/database.php';

// Core
require_once APP_PATH . 'core/Controller.php';
require_once APP_PATH . 'core/Model.php';
require_once APP_PATH . 'core/Router.php';

// Helpers
require_once APP_PATH . 'helpers/functions.php';
require_once APP_PATH . 'helpers/language.php';

// Middleware
require_once APP_PATH . 'middleware/AuthMiddleware.php';

// Models
require_once APP_PATH . 'models/User.php';
require_once APP_PATH . 'models/ActivityLog.php';
require_once APP_PATH . 'models/Search.php';
require_once APP_PATH . 'models/Category.php';
require_once APP_PATH . 'models/Product.php';
require_once APP_PATH . 'models/Supplier.php';
require_once APP_PATH . 'models/Customer.php';
require_once APP_PATH . 'models/Purchase.php';
require_once APP_PATH . 'models/PurchaseItem.php';
require_once APP_PATH . 'models/Sale.php';
require_once APP_PATH . 'models/Payment.php';
require_once APP_PATH . 'models/SaleItem.php';
require_once APP_PATH . 'models/Report.php';
require_once APP_PATH . 'models/Setting.php';


// Controllers
require_once APP_PATH . 'controllers/AuthController.php';
require_once APP_PATH . 'controllers/HomeController.php';
require_once APP_PATH . 'controllers/CategoryController.php';
require_once APP_PATH . 'controllers/ProductController.php';
require_once APP_PATH . 'controllers/SupplierController.php';
require_once APP_PATH . 'controllers/CustomerController.php';
require_once APP_PATH . 'controllers/PurchaseController.php';
require_once APP_PATH . 'controllers/SaleController.php';
require_once APP_PATH . 'controllers/ReportController.php';
require_once APP_PATH . 'controllers/UserController.php';
require_once APP_PATH . 'controllers/SearchController.php';
require_once APP_PATH . 'controllers/NotificationController.php';
require_once APP_PATH . 'controllers/SettingsController.php';