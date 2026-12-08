<?php

class Customer extends Model
{
    public function all()
    {
        $stmt = $this->db->query("
            SELECT *
            FROM customers
            ORDER BY customer_name ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM customers
            WHERE id=?
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /*
     * Find customer by phone number
     */
    public function findByPhone($phone)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM customers
            WHERE phone = ?
            LIMIT 1
        ");

        $stmt->execute([$phone]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /*
     * Find customer by phone number,
     * excluding the current customer.
     * Used when editing.
     */
    public function findByPhoneExceptId($phone, $id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM customers
            WHERE phone = ?
            AND id != ?
            LIMIT 1
        ");

        $stmt->execute([
            $phone,
            $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO customers
            (
                customer_name,
                phone,
                email,
                address
            )
            VALUES
            (
                :customer_name,
                :phone,
                :email,
                :address
            )
        ");

        return $stmt->execute($data);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE customers SET

            customer_name=:customer_name,
            phone=:phone,
            email=:email,
            address=:address

            WHERE id=:id";

        $data['id'] = $id;

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("
            DELETE FROM customers
            WHERE id=?
        ");

        return $stmt->execute([$id]);
    }

    public function count()
    {
        return $this->db
            ->query("SELECT COUNT(*) FROM customers")
            ->fetchColumn();
    }
}