<?php

class Sale extends Model
{
    public function all()
    {
        $sql = "
            SELECT
                sales.*,
                customers.customer_name,
                users.full_name,
                COALESCE(p.paid_amount, 0) AS paid_amount,
                GREATEST(sales.total_amount - COALESCE(p.paid_amount, 0), 0) AS balance_amount,
                CASE
                    WHEN COALESCE(p.paid_amount, 0) >= sales.total_amount THEN 'PAID'
                    WHEN COALESCE(p.paid_amount, 0) > 0 AND sales.due_date IS NOT NULL AND sales.due_date < CURDATE() THEN 'OVERDUE'
                    WHEN COALESCE(p.paid_amount, 0) > 0 THEN 'PARTIALLY_PAID'
                    WHEN sales.due_date IS NOT NULL AND sales.due_date < CURDATE() THEN 'OVERDUE'
                    ELSE 'UNPAID'
                END AS calculated_payment_status
            FROM sales
            LEFT JOIN customers ON customers.id = sales.customer_id
            LEFT JOIN users ON users.id = sales.user_id
            LEFT JOIN (
                SELECT sale_id, COALESCE(SUM(amount), 0) AS paid_amount
                FROM sale_payments
                GROUP BY sale_id
            ) p ON p.sale_id = sales.id
            ORDER BY sales.id DESC
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $sql = "
            INSERT INTO sales
            (
                sale_no,
                customer_id,
                user_id,
                sale_date,
                due_date,
                subtotal,
                discount,
                total_amount,
                payment_method,
                notes,
                invoice_attachment,
                payment_status
            )
            VALUES
            (
                :sale_no,
                :customer_id,
                :user_id,
                :sale_date,
                :due_date,
                :subtotal,
                :discount,
                :total_amount,
                :payment_method,
                :notes,
                :invoice_attachment,
                :payment_status
            )
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data) ? (int)$this->db->lastInsertId() : false;
    }

    public function find($id)
    {
        $sql = "
            SELECT
                sales.*,
                customers.customer_name,
                customers.phone,
                customers.address,
                users.full_name,
                COALESCE(p.paid_amount, 0) AS paid_amount,
                GREATEST(sales.total_amount - COALESCE(p.paid_amount, 0), 0) AS balance_amount,
                CASE
                    WHEN COALESCE(p.paid_amount, 0) >= sales.total_amount THEN 'PAID'
                    WHEN COALESCE(p.paid_amount, 0) > 0 AND sales.due_date IS NOT NULL AND sales.due_date < CURDATE() THEN 'OVERDUE'
                    WHEN COALESCE(p.paid_amount, 0) > 0 THEN 'PARTIALLY_PAID'
                    WHEN sales.due_date IS NOT NULL AND sales.due_date < CURDATE() THEN 'OVERDUE'
                    ELSE 'UNPAID'
                END AS calculated_payment_status
            FROM sales
            LEFT JOIN customers ON customers.id = sales.customer_id
            LEFT JOIN users ON users.id = sales.user_id
            LEFT JOIN (
                SELECT sale_id, COALESCE(SUM(amount), 0) AS paid_amount
                FROM sale_payments
                GROUP BY sale_id
            ) p ON p.sale_id = sales.id
            WHERE sales.id = ?
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function customerAccount($customerId)
    {
        $sql = "
            SELECT
                sales.*,
                COALESCE(p.paid_amount, 0) AS paid_amount,
                GREATEST(sales.total_amount - COALESCE(p.paid_amount, 0), 0) AS balance_amount,
                CASE
                    WHEN COALESCE(p.paid_amount, 0) >= sales.total_amount THEN 'PAID'
                    WHEN COALESCE(p.paid_amount, 0) > 0 AND sales.due_date IS NOT NULL AND sales.due_date < CURDATE() THEN 'OVERDUE'
                    WHEN COALESCE(p.paid_amount, 0) > 0 THEN 'PARTIALLY_PAID'
                    WHEN sales.due_date IS NOT NULL AND sales.due_date < CURDATE() THEN 'OVERDUE'
                    ELSE 'UNPAID'
                END AS calculated_payment_status
            FROM sales
            LEFT JOIN (
                SELECT sale_id, COALESCE(SUM(amount), 0) AS paid_amount
                FROM sale_payments
                GROUP BY sale_id
            ) p ON p.sale_id = sales.id
            WHERE sales.customer_id = ?
            ORDER BY sales.sale_date DESC, sales.id DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$customerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updatePaymentStatus($saleId, $status)
    {
        $allowed = ['UNPAID', 'PARTIALLY_PAID', 'PAID', 'OVERDUE'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $stmt = $this->db->prepare("UPDATE sales SET payment_status = ? WHERE id = ?");
        return $stmt->execute([$status, (int)$saleId]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM sales WHERE id = ?");
        return $stmt->execute([(int)$id]);
    }

    public function count()
    {
        return $this->db->query("SELECT COUNT(*) FROM sales")->fetchColumn();
    }

    public function todayTotal()
    {
        $stmt = $this->db->query("SELECT COALESCE(SUM(total_amount), 0) FROM sales WHERE DATE(sale_date) = CURDATE()");
        return $stmt->fetchColumn() ?? 0;
    }
    public function todayCount()
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM sales WHERE DATE(sale_date) = CURDATE()");
        return (int)$stmt->fetchColumn();
    }

    public function recent($limit = 5)
    {
        $limit = max(1, min(50, (int)$limit));
        $stmt = $this->db->query("
            SELECT sales.*, customers.customer_name
            FROM sales
            LEFT JOIN customers ON customers.id = sales.customer_id
            ORDER BY sales.sale_date DESC, sales.id DESC
            LIMIT {$limit}
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
