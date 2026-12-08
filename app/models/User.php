<?php

class User extends Model
{
    // =========================================================
    // FIND USER BY USERNAME
    // =========================================================

    public function findByUsername($username)
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM users
             WHERE username = ?
             LIMIT 1"
        );

        $stmt->execute([$username]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // =========================================================
    // UPDATE LAST LOGIN
    // =========================================================

    public function updateLastLogin($id)
    {
        $stmt = $this->db->prepare(
            "UPDATE users
             SET last_login = NOW()
             WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }


    // =========================================================
    // COUNT USERS
    // =========================================================

    public function count()
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) AS total
             FROM users"
        );

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }


    // =========================================================
    // GET ALL USERS
    // =========================================================

    public function all()
    {
        $stmt = $this->db->query(
            "SELECT
                id,
                full_name,
                username,
                role,
                language,
                status,
                created_at,
                last_login
             FROM users
             ORDER BY full_name ASC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // =========================================================
    // FIND USER
    // =========================================================

    public function find($id)
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM users
             WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // =========================================================
    // CREATE USER
    // =========================================================

    public function create($data)
    {
        $sql = "
            INSERT INTO users
            (
                full_name,
                username,
                password,
                role,
                language,
                status
            )
            VALUES
            (
                :full_name,
                :username,
                :password,
                :role,
                :language,
                :status
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':full_name' => $data['full_name'],
            ':username' => $data['username'],
            ':password' => $data['password'],
            ':role' => $data['role'],
            ':language' => $data['language'],
            ':status' => $data['status']
        ]);
    }


    // =========================================================
    // UPDATE USER
    // =========================================================

    public function update($id, $data)
    {
        if (isset($data['password'])) {

            $sql = "
                UPDATE users SET
                    full_name = :full_name,
                    username = :username,
                    password = :password,
                    role = :role,
                    language = :language,
                    status = :status
                WHERE id = :id
            ";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':full_name' => $data['full_name'],
                ':username' => $data['username'],
                ':password' => $data['password'],
                ':role' => $data['role'],
                ':language' => $data['language'],
                ':status' => $data['status'],
                ':id' => $id
            ]);
        }


        $sql = "
            UPDATE users SET
                full_name = :full_name,
                username = :username,
                role = :role,
                language = :language,
                status = :status
            WHERE id = :id
        ";


        $stmt = $this->db->prepare($sql);


        return $stmt->execute([
            ':full_name' => $data['full_name'],
            ':username' => $data['username'],
            ':role' => $data['role'],
            ':language' => $data['language'],
            ':status' => $data['status'],
            ':id' => $id
        ]);
    }


    // =========================================================
    // UPDATE CURRENT USER LANGUAGE
    // =========================================================

    public function updateLanguage($id, $language)
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET language = ?
            WHERE id = ?
        ");

        return $stmt->execute([$language, $id]);
    }


    // =========================================================
    // DELETE USER
    // =========================================================

   public function delete($id)
{
    // Users can be referenced by purchases, sales, and activity logs.
    // Keep the account if any linked record exists so history and audit logs
    // remain valid.
    $stmt = $this->db->prepare("
        SELECT COUNT(*) FROM purchases WHERE user_id = ?
    ");
    $stmt->execute([$id]);
    $purchaseCount = (int)$stmt->fetchColumn();

    $stmt = $this->db->prepare("
        SELECT COUNT(*) FROM sales WHERE user_id = ?
    ");
    $stmt->execute([$id]);
    $saleCount = (int)$stmt->fetchColumn();

    $stmt = $this->db->prepare("
        SELECT COUNT(*) FROM activity_logs WHERE user_id = ?
    ");
    $stmt->execute([$id]);
    $activityCount = (int)$stmt->fetchColumn();

    if ($purchaseCount > 0 || $saleCount > 0 || $activityCount > 0) {
        $stmt = $this->db->prepare(
            "UPDATE users
             SET status = 'Inactive'
             WHERE id = ?"
        );
        $stmt->execute([$id]);
        return 'inactive';
    }

    $stmt = $this->db->prepare(
        "DELETE FROM users
         WHERE id = ?"
    );
    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
}
}