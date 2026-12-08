<?php

class Category extends Model
{
    public function all()
    {
        $stmt = $this->db->query("
            SELECT *
            FROM categories
            ORDER BY category_name ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM categories
            WHERE id=?
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO categories
            (
                category_name,
                description
            )
            VALUES
            (
                :category_name,
                :description
            )
        ");

        return $stmt->execute($data);
    }

    public function update($id,$data)
    {
        $sql="UPDATE categories SET

            category_name=:category_name,
            description=:description

            WHERE id=:id";

        $data['id']=$id;

        $stmt=$this->db->prepare($sql);

        return $stmt->execute($data);
    }

    public function delete($id)
    {
        // Products reference categories.id, so a category that is still
        // assigned to products must be preserved for referential integrity.
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM products
            WHERE category_id = ?
        ");
        $stmt->execute([$id]);

        $productCount = (int) $stmt->fetchColumn();

        if ($productCount > 0) {
            return 'in_use';
        }

        $stmt = $this->db->prepare("
            DELETE FROM categories
            WHERE id = ?
        ");
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0 ? 'deleted' : false;
    }

    public function count()
    {
        return $this->db
            ->query("SELECT COUNT(*) FROM categories")
            ->fetchColumn();
    }
}