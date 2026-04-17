<?php

// 1. Abstract Class
abstract class Notification {
    protected $recipient;

    public function __construct($recipient) {
        $this->recipient = $recipient;
    }
    
    // abstract method（子类必须实现）
    abstract public function send($message);

    // final method（不能被 override）
    final public function logNotification($message) {
        echo "Logging notification for " .date('Y-m-d H:i:s') . ": $message<br>";
    }
}

// 2. Email Notification
class EmailNotification extends Notification {
    public function send($message) {
        echo "Sending Email to {$this->recipient}: $message<br>";
        $this->logNotification($message);
    }
}

// 3. SMS Notification
class SmsNotification extends Notification {
    public function send($message) {
        echo "Sending SMS to {$this->recipient}: $message<br>";
        $this->logNotification($message);
    }
}

// （加分）4. WhatsApp Notification
class WhatsAppNotification extends Notification {
    public function send($message) {
        echo "Sending WhatsApp to {$this->recipient}: $message<br>";
        $this->logNotification($message);
    }
}

// 5. Order Service
class OrderService {
    public function placeOrder($orderID, array $notifications) {
        echo "<h3>Order placed successfully!</h3>";

        $message = "Your order has been confirmed.";

        foreach ($notifications as $notification) {
            if($notification instanceof Notification) {
                $notification->send($message);
            }
        }
    }
}

// ======================
// 🔥 TEST
// ======================

$orderService = new OrderService();

$notifications = [
    new EmailNotification("user@gmail.com"),
    new SmsNotification("0123456789"),
    new WhatsAppNotification("0123456789")
];
 
$orderService->placeOrder("ORD001", $notifications);

?>