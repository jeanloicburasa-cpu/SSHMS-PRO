<?php

require_once 'bootstrap.php';

// Determine requested action
$action = $_GET['action'] ?? 'home';

switch ($action) {

case 'settings':
    (new SettingsController())->index();
    break;

case 'update_settings':
    (new SettingsController())->update();
    break;

    // ==========================
    // Authentication
    // ==========================

    case 'login':
        (new AuthController())->login();
        break;

    case 'authenticate':
        (new AuthController())->authenticate();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    case 'update_language':
        (new AuthController())->updateLanguage();
        break;


    // ==========================
    // Dashboard
    // ==========================

    case 'home':

        if (isset($_SESSION['user'])) {
            (new HomeController())->index();
        } else {
            (new AuthController())->login();
        }

        break;


    // ==========================
    // Categories
    // ==========================

    case 'categories':
        (new CategoryController())->index();
        break;

    case 'create_category':
        (new CategoryController())->create();
        break;

    case 'store_category':
        (new CategoryController())->store();
        break;

    case 'edit_category':
        (new CategoryController())->edit();
        break;

    case 'update_category':
        (new CategoryController())->update();
        break;

    case 'delete_category':
        (new CategoryController())->delete();
        break;


    // ==========================
    // Products
    // ==========================

    case 'products':
        (new ProductController())->index();
        break;

    case 'create_product':
        (new ProductController())->create();
        break;

    case 'save_product':
        (new ProductController())->save();
        break;

    case 'edit_product':
        (new ProductController())->edit();
        break;

    case 'update_product':
        (new ProductController())->update();
        break;

    case 'delete_product':
        (new ProductController())->delete();
        break;


    // ==========================
    // Suppliers
    // ==========================

    case 'suppliers':
        (new SupplierController())->index();
        break;

    case 'create_supplier':
        (new SupplierController())->create();
        break;

    case 'store_supplier':
        (new SupplierController())->store();
        break;

    case 'edit_supplier':
        (new SupplierController())->edit();
        break;

    case 'update_supplier':
        (new SupplierController())->update();
        break;

    case 'delete_supplier':
        (new SupplierController())->delete();
        break;


    // ==========================
    // Customers
    // ==========================

    case 'customers':
        (new CustomerController())->index();
        break;

    case 'create_customer':
        (new CustomerController())->create();
        break;

    case 'store_customer':
        (new CustomerController())->store();
        break;

    case 'edit_customer':
        (new CustomerController())->edit();
        break;

    case 'update_customer':
        (new CustomerController())->update();
        break;

    case 'delete_customer':
        (new CustomerController())->delete();
        break;

    case 'customer_account':
        (new CustomerController())->account();
        break;


    // ==========================
    // Purchases
    // ==========================

    case 'purchases':
        (new PurchaseController())->index();
        break;

    case 'create_purchase':
        (new PurchaseController())->create();
        break;

    case 'store_purchase':
        (new PurchaseController())->store();
        break;

    case 'edit_purchase':
        (new PurchaseController())->edit();
        break;

    case 'update_purchase':
        (new PurchaseController())->update();
        break;

    case 'view_purchase':
        (new PurchaseController())->showPurchase();
        break;

    case 'print_purchase':
        (new PurchaseController())->print();
        break;

    case 'delete_purchase':
        (new PurchaseController())->delete();
        break;


    // ==========================
    // Sales
    // ==========================

    case 'sales':
        (new SaleController())->index();
        break;

    case 'create_sale':
        (new SaleController())->create();
        break;

    case 'store_sale':
        (new SaleController())->store();
        break;

    case 'invoice_sale':
        (new SaleController())->invoice();
        break;

    case 'print_sale':
        (new SaleController())->print();
        break;

    case 'record_payment':
        (new SaleController())->recordPayment();
        break;

    case 'payment_receipt':
        (new SaleController())->paymentReceipt();
        break;


    case 'delete_sale':
        (new SaleController())->delete();
        break;


    // ==========================
    // Reports
    // ==========================

    case 'reports':
        (new ReportController())->index();
        break;

    case 'sales_report':
        (new ReportController())->sales();
        break;

    case 'purchase_report':
        (new ReportController())->purchases();
        break;

    case 'stock_report':
        (new ReportController())->stock();
        break;

    case 'customer_report':
        (new ReportController())->customers();
        break;

    case 'supplier_report':
        (new ReportController())->suppliers();
        break;

    case 'low_stock_report':
        (new ReportController())->lowStock();
        break;


    // ==========================
    // Users
    // ==========================

    case 'users':
        (new UserController())->index();
        break;

    case 'create_user':
        (new UserController())->create();
        break;

    case 'store_user':
        (new UserController())->store();
        break;

    case 'edit_user':
        (new UserController())->edit();
        break;

    case 'update_user':
        (new UserController())->update();
        break;

    case 'delete_user':
        (new UserController())->delete();
        break;

    // ==========================
    // Notifications
    // ==========================

    case 'notification_data':
        (new NotificationController())->data();
        break;

    case 'mark_notification_read':
        (new NotificationController())->markRead();
        break;

    case 'mark_notifications_read':
        (new NotificationController())->markAllRead();
        break;


    // ==========================
    // Global Search
    // ==========================

    case 'search':
        (new SearchController())->index();
        break;

    case 'search_suggestions':
        (new SearchController())->suggestions();
        break;


    // ==========================
    // Default
    // ==========================

    default:

        if (isset($_SESSION['user'])) {
            (new HomeController())->index();
        } else {
            (new AuthController())->login();
        }

        break;
}