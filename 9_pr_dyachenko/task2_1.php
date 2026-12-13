<?php
interface NotificationInterface {
    public const MAX_LENGTH = 250;
    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface {
    public function send(string $recipient, string $message): bool {
        return str_contains($recipient, '@') && strlen($message) <= self::MAX_LENGTH;
    }
    public function getChannelName(): string { return "Email"; }
}

class SmsNotification implements NotificationInterface {
    public function send(string $recipient, string $message): bool {
        return str_starts_with($recipient, '+') && strlen($message) <= 70;
    }
    public function getChannelName(): string { return "SMS"; }
}

class PushNotification implements NotificationInterface {
    public function send(string $recipient, string $message): bool { return true; }
    public function getChannelName(): string { return "Push"; }
    public function getMessage(string $message): string { return substr($message, 0, self::MAX_LENGTH); }
}

class NotificationService {
    public function sendAll(array $channels, string $recipient, string $message): void {
        foreach ($channels as $ch) {
            $name = $ch->getChannelName();
            $msg = ($ch instanceof PushNotification) ? $ch->getMessage($message) : $message;
            $res = $ch->send($recipient, $msg);
            $status = $res ? "успешно" : "ошибка";
            echo "{$name}: {$status}" . PHP_EOL;
        }
    }
}

$service = new NotificationService();
$channels = [new EmailNotification(), new SmsNotification(), new PushNotification()];

echo "Короткое сообщение" . PHP_EOL;
$service->sendAll($channels, "user@mail.com", "Привет");

echo "Слишком длинное сообщение" . PHP_EOL;
$longMsg = str_repeat("a", 300);
$service->sendAll($channels, "badmail", $longMsg);