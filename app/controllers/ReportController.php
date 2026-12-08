<?php

class ReportController extends Controller
{
    private function checkAuth()
    {
        AuthMiddleware::check();
    }


    // =========================
    // REPORT HOME
    // =========================
    public function index()
    {
        $this->checkAuth();

        $this->view('reports/index', [
            'page_title' => 'Reports'
        ]);
    }


    // =========================
    // SALES REPORT
    // =========================
    public function sales()
    {
        $this->checkAuth();

        $report = new Report();

        $sales = $report->salesReport();

        $this->view('reports/sales', [
            'page_title' => 'Sales Report',
            'sales'      => $sales
        ]);
    }


    // =========================
    // PURCHASE REPORT
    // =========================
    public function purchases()
    {
        $this->checkAuth();

        $report = new Report();

        $purchases = $report->purchaseReport();

        $this->view('reports/purchases', [
            'page_title' => 'Purchase Report',
            'purchases'  => $purchases
        ]);
    }


    // =========================
    // STOCK REPORT
    // =========================
    public function stock()
    {
        $this->checkAuth();

        $report = new Report();

        $products = $report->stockReport();

        $this->view('reports/stock', [
            'page_title' => 'Stock Report',
            'products'   => $products
        ]);
    }


    // =========================
    // CUSTOMER REPORT
    // =========================
    public function customers()
    {
        $this->checkAuth();

        $report = new Report();

        $customers = $report->customerReport();

        $this->view('reports/customers', [
            'page_title' => 'Customer Report',
            'customers'  => $customers
        ]);
    }


    // =========================
    // SUPPLIER REPORT
    // =========================
    public function suppliers()
    {
        $this->checkAuth();

        $report = new Report();

        $suppliers = $report->supplierReport();

        $this->view('reports/suppliers', [
            'page_title' => 'Supplier Report',
            'suppliers'  => $suppliers
        ]);
    }


    // =========================
    // LOW STOCK REPORT
    // =========================
    public function lowStock()
    {
        $this->checkAuth();

        $report = new Report();

        $products = $report->lowStockReport();

        $this->view('reports/low_stock', [
            'page_title' => 'Low Stock Report',
            'products'   => $products
        ]);
    }
}