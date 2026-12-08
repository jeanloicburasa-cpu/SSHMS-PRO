<?php

class PurchaseItem extends Model
{
    public function create($data)
    {
        $sql = "INSERT INTO purchase_items
        (
            purchase_id,
            product_id,
            quantity,
            buying_price,
            total
        )
        VALUES
        (
            :purchase_id,
            :product_id,
            :quantity,
            :buying_price,
            :total
        )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }


    public function getItems($purchaseId)
    {
        $sql = "SELECT
                    purchase_items.*,
                    products.product_name
                FROM purchase_items
                JOIN products
                ON purchase_items.product_id = products.id
                WHERE purchase_items.purchase_id = ?
                ORDER BY purchase_items.id ASC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$purchaseId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function deleteByPurchase($purchaseId)
    {
        $stmt = $this->db->prepare("
            DELETE FROM purchase_items
            WHERE purchase_id = ?
        ");

        return $stmt->execute([$purchaseId]);
    }
}   