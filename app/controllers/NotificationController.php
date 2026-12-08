<?php

class NotificationController extends Controller
{
    private $activityLog;

    public function __construct()
    {
        AuthMiddleware::check();

        $this->activityLog = new ActivityLog();
    }

    /**
     * Return notifications as JSON
     */
    public function data()
    {
        header('Content-Type: application/json');

        $userId = $_SESSION['user']['id'];

        $notifications = $this->activityLog->getRecent($userId, 10);
        $unreadCount = $this->activityLog->countUnread($userId);

        echo json_encode([
            'success' => true,
            'unread_count' => $unreadCount,
            'notifications' => $notifications
        ]);

        exit;
    }

    /**
     * Mark one notification as read
     */
    public function markRead()
    {
        header('Content-Type: application/json');

        $userId = $_SESSION['user']['id'];
        $id = $_POST['id'] ?? null;

        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'Notification ID is required.'
            ]);
            exit;
        }

        $result = $this->activityLog->markRead($id, $userId);

        echo json_encode([
            'success' => $result
        ]);

        exit;
    }

    /**
     * Mark all notifications as read
     */
    public function markAllRead()
    {
        header('Content-Type: application/json');

        $userId = $_SESSION['user']['id'];

        $result = $this->activityLog->markAllRead($userId);

        echo json_encode([
            'success' => $result
        ]);

        exit;
    }
}