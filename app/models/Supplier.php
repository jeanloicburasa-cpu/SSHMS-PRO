<?php

class Supplier extends Model
{
    // Get all suppliers
    public function all()
    {
        $stmt = $this->db->query("
            SELECT *
            FROM suppliers
            ORDER BY supplier_name ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Find one supplier
    public function find($id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM suppliers
            WHERE id=?
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create supplier
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO suppliers
            (
                supplier_name,
                phone,
                email,
                address
            )
            VALUES
            (
                :supplier_name,
                :phone,
                :email,
                :address
            )
        ");

        return $stmt->execute($data);
    }

    // Update supplier
  public function update($id, $data)
{
    $sql = "
        UPDATE suppliers SET

        supplier_name = :supplier_name,
        phone = :phone,
        email = :email,
        address = :address,
        status = :status

        WHERE id = :id
    ";

    $data['id'] = $id;

    $stmt = $this->db->prepare($sql);

    return $stmt->execute($data);
}
    // Delete supplier
   public function delete($id)
{
    // Check whether this supplier has purchase history
    $stmt = $this->db->prepare("
        SELECT COUNT(*)
        FROM purchases
        WHERE supplier_id = ?
    ");

    $stmt->execute([$id]);

    $purchaseCount = $stmt->fetchColumn();

    // Supplier has purchase history
    if ($purchaseCount > 0) {

        // Don't delete the supplier.
        // Mark it inactive instead.
        $stmt = $this->db->prepare("
            UPDATE suppliers
            SET status = 'Inactive'
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        return 'inactive';
    }

    // Supplier has no purchase history, so it can be deleted
    $stmt = $this->db->prepare("
        DELETE FROM suppliers
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    return 'deleted';
}

    // Count suppliers
    public function count()
    {
        return $this->db
            ->query("SELECT COUNT(*) FROM suppliers")
            ->fetchColumn();
    }
}