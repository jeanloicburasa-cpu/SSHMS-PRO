<?php

class Payment extends Model
{
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO sale_payments
            (sale_id, user_id, payment_date, amount, payment_method, reference, notes)
            VALUES
            (:sale_id, :user_id, :payment_date, :amount, :payment_method, :reference, :notes)
        ");

        return $stmt->execute($data) ? (int)$this->db->lastInsertId() : false;
    }

    public function forSale($saleId)
    {
        $stmt = $this->db->prepare("
            SELECT sp.*, u.full_name
            FROM sale_payments sp
            LEFT JOIN users u ON u.id = sp.user_id
            WHERE sp.sale_id = ?
            ORDER BY sp.payment_date ASC, sp.id ASC
        ");
        $stmt->execute([(int)$saleId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function totalForSale($saleId)
    {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(amount), 0) FROM sale_payments WHERE sale_id = ?");
        $stmt->execute([(int)$saleId]);
        return (float)$stmt->fetchColumn();
    }

    public function countForSale($saleId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM sale_payments WHERE sale_id = ?");
        $stmt->execute([(int)$saleId]);
        return (int)$stmt->fetchColumn();
    }
}
