<?php

class ActivityLog extends Model
{
    /**
     * Get recent notifications for the current user
     */
    public function getRecent($userId, $limit = 10)
    {
        $limit = (int) $limit;

        $sql = "
            SELECT id, user_id, action, module, description, is_read, created_at
            FROM activity_logs
            WHERE user_id = ?
            ORDER BY id DESC
            LIMIT $limit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count unread notifications
     */
    public function countUnread($userId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM activity_logs
            WHERE user_id = ?
            AND is_read = 0
        ");

        $stmt->execute([$userId]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Mark one notification as read
     */
    public function markRead($id, $userId)
    {
        $stmt = $this->db->prepare("
            UPDATE activity_logs
            SET is_read = 1
            WHERE id = ?
            AND user_id = ?
        ");

        return $stmt->execute([$id, $userId]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllRead($userId)
    {
        $stmt = $this->db->prepare("
            UPDATE activity_logs
            SET is_read = 1
            WHERE user_id = ?
            AND is_read = 0
        ");

        return $stmt->execute([$userId]);
    }

    /**
     * Create an activity log
     */
    public function create($userId, $action, $module, $description = null)
    {
        $stmt = $this->db->prepare("
            INSERT INTO activity_logs
            (user_id, action, module, description)
            VALUES (?, ?, ?, ?)
        ");

        return $stmt->execute([
            $userId,
            $action,
            $module,
            $description
        ]);
    }
}