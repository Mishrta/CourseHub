<?php
namespace App\Model;

class ContactModel {
    public static function saveMessageToDatabase(string $name, string $email, string $subject, string $message, \PDO $conn): bool {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message)
                                VALUES (:name, :email, :subject, :message)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':message', $message);

        return $stmt->execute();
    }
}
