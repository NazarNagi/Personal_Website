<?php
require_once __DIR__ . '/../ContactMessage.php';

class ContactMessageRepository
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function createMessage(ContactMessage $message)
    {
        $stmt = $this->db->prepare("INSERT INTO ContactMessage (user_id, sender_name, sender_email, subject, message, is_read) 
                                    VALUES (:user_id, :sender_name, :sender_email, :subject, :message, :is_read)");
        return $stmt->execute([
            'user_id' => $message->getUserId(),
            'sender_name' => $message->getSenderName(),
            'sender_email' => $message->getSenderEmail(),
            'subject' => $message->getSubject(),
            'message' => $message->getMessage(),
            'is_read' => $message->isRead() ? 1 : 0
        ]);
    }

    public function findMessagesByUserId($user_id)
    {
        $stmt = $this->db->prepare("SELECT * FROM ContactMessage WHERE user_id = :user_id ORDER BY created_at DESC");
        $stmt->execute(['user_id' => $user_id]);
        
        $messages = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $messages[] = new ContactMessage(
                $row['user_id'],
                $row['sender_name'],
                $row['sender_email'],
                $row['subject'],
                $row['message'],
                $row['is_read'],
                $row['id'],
                $row['created_at']
            );
        }
        return $messages;
    }
    
    public function getUnreadCount($user_id)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) as unread_count FROM ContactMessage WHERE user_id = :user_id AND is_read = 0");
        $stmt->execute(['user_id' => $user_id]);
        return (int) $stmt->fetchColumn();
    }

    public function markAsRead($id, $user_id)
    {
        $stmt = $this->db->prepare("UPDATE ContactMessage SET is_read = 1 WHERE id = :id AND user_id = :user_id");
        return $stmt->execute(['id' => $id, 'user_id' => $user_id]);
    }

    public function deleteMessage($id, $user_id)
    {
        $stmt = $this->db->prepare("DELETE FROM ContactMessage WHERE id = :id AND user_id = :user_id");
        return $stmt->execute(['id' => $id, 'user_id' => $user_id]);
    }
}
