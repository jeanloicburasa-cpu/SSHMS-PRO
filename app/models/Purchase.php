<?php

class Purchase extends Model
{
    // Get all purchases
    public function all()
    {
        $sql = "SELECT purchases.*, suppliers.supplier_name
                FROM purchases
                JOIN suppliers
                ON purchases.supplier_id = suppliers.id
                ORDER BY purchases.id DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }


    // Get one purchase
    public function find($id)
    {
        $sql = "SELECT
                    purchases.*,
                    suppliers.supplier_name
                FROM purchases
                JOIN suppliers
                ON purchases.supplier_id = suppliers.id
                WHERE purchases.id = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // Save purchase
    public function create($data)
    {
        $sql = "INSERT INTO purchases
        (
            purchase_no,
            supplier_id,
            user_id,
            purchase_date,
            total_amount,
            notes
        )
        VALUES
        (
            :purchase_no,
            :supplier_id,
            :user_id,
            :purchase_date,
            :total_amount,
            :notes
        )";

        $stmt = $this->db->prepare($sql);

        $stmt->execute($data);

        return $this->db->lastInsertId();
    }


    // Update purchase
    public function update($id, $data)
    {
        $sql = "UPDATE purchases
                SET
                    supplier_id = :supplier_id,
                    purchase_date = :purchase_date,
                    total_amount = :total_amount,
                    notes = :notes
                WHERE id = :id";

        $data['id'] = $id;

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }


    // Count purchases
    public function count()
    {
        return $this->db
            ->query("SELECT COUNT(*) FROM purchases")
            ->fetchColumn();
    }
}