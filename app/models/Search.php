<?php

class Search extends Model
{
    public function search($term, $isAdmin = false)
    {
        $term = trim($term);

        if ($term === '') {
            return [];
        }

        $like = '%' . $term . '%';

        $results = [];

        /*
         * =========================
         * PRODUCTS
         * =========================
         */

        $stmt = $this->db->prepare("
            SELECT
                id,
                product_name
            FROM products
            WHERE product_name LIKE ?
            ORDER BY product_name ASC
            LIMIT 10
        ");

        $stmt->execute([$like]);

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {

            $results[] = [
                'type' => 'Product',
                'icon' => 'fa-box',
                'name' => $row['product_name'],
                'url' => BASE_URL . 'index.php?action=products'
            ];
        }


        /*
         * =========================
         * CATEGORIES
         * =========================
         */

        $stmt = $this->db->prepare("
            SELECT
                id,
                category_name
            FROM categories
            WHERE category_name LIKE ?
            ORDER BY category_name ASC
            LIMIT 10
        ");

        $stmt->execute([$like]);

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {

            $results[] = [
                'type' => 'Category',
                'icon' => 'fa-layer-group',
                'name' => $row['category_name'],
                'url' => BASE_URL . 'index.php?action=categories'
            ];
        }


        /*
         * =========================
         * SUPPLIERS
         * =========================
         */

        $stmt = $this->db->prepare("
            SELECT
                id,
                supplier_name
            FROM suppliers
            WHERE supplier_name LIKE ?
            ORDER BY supplier_name ASC
            LIMIT 10
        ");

        $stmt->execute([$like]);

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {

            $results[] = [
                'type' => 'Supplier',
                'icon' => 'fa-truck',
                'name' => $row['supplier_name'],
                'url' => BASE_URL . 'index.php?action=suppliers'
            ];
        }


        /*
         * =========================
         * CUSTOMERS
         * =========================
         */

        $stmt = $this->db->prepare("
            SELECT
                id,
                customer_name
            FROM customers
            WHERE customer_name LIKE ?
            ORDER BY customer_name ASC
            LIMIT 10
        ");

        $stmt->execute([$like]);

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {

            $results[] = [
                'type' => 'Customer',
                'icon' => 'fa-user',
                'name' => $row['customer_name'],
                'url' => BASE_URL . 'index.php?action=customers'
            ];
        }


        /*
         * =========================
         * USERS
         * ADMIN ONLY
         * =========================
         */

        if ($isAdmin) {

            $stmt = $this->db->prepare("
                SELECT
                    id,
                    full_name,
                    username
                FROM users
                WHERE full_name LIKE ?
                   OR username LIKE ?
                ORDER BY full_name ASC
                LIMIT 10
            ");

            $stmt->execute([
                $like,
                $like
            ]);

            foreach (
                $stmt->fetchAll(PDO::FETCH_ASSOC)
                as $row
            ) {

                $results[] = [
                    'type' => 'User',
                    'icon' => 'fa-user-shield',
                    'name' =>
                        $row['full_name'] .
                        ' (' .
                        $row['username'] .
                        ')',
                    'url' =>
                        BASE_URL .
                        'index.php?action=users'
                ];
            }
        }


        return $results;
    }
}