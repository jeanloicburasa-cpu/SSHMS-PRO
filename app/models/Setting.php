<?php

class Setting extends Model
{
    public function get()
    {
        $stmt = $this->db->query(
            "SELECT * FROM settings ORDER BY id ASC LIMIT 1"
        );

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data)
    {
        $sql = "
            UPDATE settings SET
                business_name = :business_name,
                address = :address,
                phone = :phone,
                email = :email,
                currency = :currency,
                low_stock_limit = :low_stock_limit
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':business_name' => $data['business_name'],
            ':address' => $data['address'],
            ':phone' => $data['phone'],
            ':email' => $data['email'],
            ':currency' => $data['currency'],
            ':low_stock_limit' => $data['low_stock_limit'],
            ':id' => $id
        ]);
    }
}