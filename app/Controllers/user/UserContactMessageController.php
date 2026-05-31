<?php

class UserContactMessageController
{
    private $messageService;

    public function __construct(ContactMessageService $messageService)
    {
        $this->messageService = $messageService;
    }

    public function store(array $postData)
    {
        // This is called by guests submitting the contact form on a user's portfolio.
        // We need the ID of the user they are sending the message to.
        $user_id = $postData['user_id'] ?? null;
        $return_url = $postData['return_url'] ?? 'index.php'; // Where to redirect back to (e.g. the user's portfolio)

        if (!$user_id) {
            header("Location: $return_url&error=" . urlencode('Unable to send message: Recipient not found.'));
            exit;
        }

        try {
            $this->messageService->sendMessage($user_id, $postData);
            header("Location: $return_url&success=" . urlencode('Your message has been sent successfully!'));
            exit;
        } catch (Exception $e) {
            header("Location: $return_url&error=" . urlencode($e->getMessage()));
            exit;
        }
    }

    public function destroy($id)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $user_id = $_SESSION['user_id'] ?? null;

        if (!$user_id) {
            header('Location: index.php?action=login');
            exit;
        }

        try {
            $this->messageService->deleteMessage($id, $user_id);
            header('Location: index.php?action=dashboard&page=messages&success=' . urlencode('Message deleted.'));
            exit;
        } catch (Exception $e) {
            header('Location: index.php?action=dashboard&page=messages&error=' . urlencode('Unable to delete message.'));
            exit;
        }
    }
    
    public function markRead($id)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $user_id = $_SESSION['user_id'] ?? null;

        if (!$user_id) {
            header('Location: index.php?action=login');
            exit;
        }

        try {
            $this->messageService->markAsRead($id, $user_id);
            header('Location: index.php?action=dashboard&page=messages&success=' . urlencode('Message marked as read.'));
            exit;
        } catch (Exception $e) {
            header('Location: index.php?action=dashboard&page=messages&error=' . urlencode('Unable to mark message as read.'));
            exit;
        }
    }
}
