<?php

class Report extends Model
{
    // =========================
    // SALES REPORT
    // =========================
    public function salesReport()
    {
        $sql = "SELECT
                    s.id,
                    s.sale_no,
                    c.customer_name,
                    s.sale_date,
                    s.payment_method,
                    s.total_amount
                FROM sales s
                LEFT JOIN customers c
                    ON s.customer_id = c.id
                ORDER BY s.sale_date DESC, s.id DESC";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }


    // =========================
    // PURCHASE REPORT
    // =========================
    public function purchaseReport()
    {
        $sql = "SELECT
                    p.id,
                    p.purchase_no,
                    s.supplier_name,
                    p.purchase_date,
                    p.total_amount
                FROM purchases p
                LEFT JOIN suppliers s
                    ON p.supplier_id = s.id
                ORDER BY p.purchase_date DESC, p.id DESC";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }


    // =========================
    // STOCK REPORT
    // =========================
    public function stockReport()
    {
        $sql = "SELECT
                    p.*,
                    c.category_name
                FROM products p
                LEFT JOIN categories c
                    ON p.category_id = c.id
                WHERE p.status = 'Active'
                ORDER BY p.product_name ASC";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }


    // =========================
    // CUSTOMER REPORT
    // =========================
    public function customerReport()
    {
        $sql = "SELECT
                    c.id,
                    c.customer_name,
                    c.phone,
                    c.email,
                    c.address
                FROM customers c
                ORDER BY c.customer_name ASC";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }


    // =========================
    // SUPPLIER REPORT
    // =========================
    public function supplierReport()
    {
        $sql = "SELECT
                    s.id,
                    s.supplier_name,
                    s.phone,
                    s.email,
                    s.address
                FROM suppliers s
                ORDER BY s.supplier_name ASC";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }


    // =========================
    // LOW STOCK REPORT
    // =========================
    public function lowStockReport()
    {
        $sql = "SELECT
                    p.*,
                    c.category_name
                FROM products p
                LEFT JOIN categories c
                    ON p.category_id = c.id
                WHERE p.status = 'Active'
                  AND p.stock <= p.minimum_stock
                ORDER BY p.stock ASC, p.product_name ASC";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function lowStockCount(){ $stmt=$this->db->query("SELECT COUNT(*) FROM products WHERE status='Active' AND stock<=minimum_stock"); return (int)$stmt->fetchColumn(); }
}