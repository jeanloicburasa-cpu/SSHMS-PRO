<?php

class Product extends Model
{
    // Get all products with safe server-side sorting.
    public function all($sort = 'product_name', $order = 'ASC')
    {
        $allowedSorts = [
            'product_name' => 'p.product_name',
            'category'    => 'c.category_name',
            'buying'      => 'p.buying_price',
            'selling'     => 'p.selling_price',
            'stock'       => 'p.stock',
            'status'      => 'p.status'
        ];

        $sort = strtolower((string)$sort);
        $order = strtoupper((string)$order);

        if (!isset($allowedSorts[$sort])) {
            $sort = 'product_name';
        }

        if (!in_array($order, ['ASC', 'DESC'], true)) {
            $order = 'ASC';
        }

        $column = $allowedSorts[$sort];

        $stmt = $this->db->query("
            SELECT
                p.*,
                c.category_name
            FROM products p
            LEFT JOIN categories c
                ON p.category_id = c.id
            ORDER BY {$column} {$order}, p.id ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Find one product
    public function find($id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM products
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create product
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO products
            (
                product_name,
                category_id,
                brand,
                unit,
                buying_price,
                selling_price,
                stock,
                minimum_stock,
                status,
                image
            )
            VALUES
            (
                :product_name,
                :category_id,
                :brand,
                :unit,
                :buying_price,
                :selling_price,
                :stock,
                :minimum_stock,
                :status,
                :image
            )
        ");

        if (!$stmt->execute($data)) {
            return false;
        }

        return (int) $this->db->lastInsertId();
    }

    // Update product
    public function update($id, $data)
    {
        $sql = "
            UPDATE products SET

            product_name = :product_name,
            category_id = :category_id,
            brand = :brand,
            unit = :unit,
            buying_price = :buying_price,
            selling_price = :selling_price,
            stock = :stock,
            minimum_stock = :minimum_stock,
            status = :status,
            image = :image

            WHERE id = :id
        ";

        $data['id'] = $id;

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    // Delete product safely
    public function delete($id)
    {
        // A product cannot be physically deleted if it appears in either
        // purchase or sales history because those rows reference products.id.
        $stmt = $this->db->prepare("
            SELECT
                (SELECT COUNT(*) FROM sale_items WHERE product_id = ?) +
                (SELECT COUNT(*) FROM purchase_items WHERE product_id = ?)
        ");
        $stmt->execute([$id, $id]);

        $historyCount = (int) $stmt->fetchColumn();

        if ($historyCount > 0) {
            $stmt = $this->db->prepare("
                UPDATE products
                SET status = 'Inactive'
                WHERE id = ?
            ");
            $stmt->execute([$id]);
            return 'inactive';
        }

        $stmt = $this->db->prepare("
            DELETE FROM products
            WHERE id = ?
        ");
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0 ? 'deleted' : false;
    }

    // Increase product stock after purchase
    public function increaseStock($productId, $quantity)
    {
        $quantity = (int)$quantity;
        if ($quantity <= 0) {
            return false;
        }

        $stmt = $this->db->prepare("
            UPDATE products
            SET stock = stock + ?
            WHERE id = ?
        ");

        $stmt->execute([$quantity, $productId]);
        return $stmt->rowCount() > 0;
    }

    // Reduce stock safely. Never allow stock to become negative.
    public function decreaseStock($productId, $quantity)
    {
        $quantity = (int)$quantity;
        if ($quantity <= 0) {
            return false;
        }

        $stmt = $this->db->prepare("
            UPDATE products
            SET stock = stock - ?
            WHERE id = ?
              AND stock >= ?
        ");

        $stmt->execute([$quantity, $productId, $quantity]);
        return $stmt->rowCount() > 0;
    }

    // Count products
    public function count()
    {
        return $this->db
            ->query("SELECT COUNT(*) FROM products")
            ->fetchColumn();
    }
}
