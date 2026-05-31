<?php

class ContactMessageService
{
    private $messageRepository;

    public function __construct(ContactMessageRepository $messageRepository)
    {
        $this->messageRepository = $messageRepository;
    }

    public function sendMessage($user_id, $data)
    {
        $sender_name = trim($data['sender_name'] ?? '');
        $sender_email = trim($data['sender_email'] ?? '');
        $subject = trim($data['subject'] ?? '');
        $message_body = trim($data['message'] ?? '');

        if ($sender_name === '' || $sender_email === '' || $message_body === '') {
            throw new InvalidArgumentException("Name, email, and message are required.");
        }

        if (!filter_var($sender_email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email format.");
        }

        $message = new ContactMessage($user_id, $sender_name, $sender_email, $subject, $message_body);
        $success = $this->messageRepository->createMessage($message);

        if (!$success) {
            throw new RuntimeException("Failed to send message.");
        }

        return true;
    }

    public function getUserMessages($user_id)
    {
        return $this->messageRepository->findMessagesByUserId($user_id);
    }
    
    public function getUnreadCount($user_id)
    {
        return $this->messageRepository->getUnreadCount($user_id);
    }

    public function markAsRead($id, $user_id)
    {
        return $this->messageRepository->markAsRead($id, $user_id);
    }

    public function deleteMessage($id, $user_id)
    {
        return $this->messageRepository->deleteMessage($id, $user_id);
    }
}
