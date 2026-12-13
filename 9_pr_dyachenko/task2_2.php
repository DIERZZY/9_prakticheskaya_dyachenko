<?php
interface ValidatorInterface {
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface {
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface {
    private string $error = "";
    public function __construct(private int $min) {}
    public function validate(mixed $value): bool {
        if (strlen((string)$value) < $this->min) { $this->error = "Меньше {$this->min}"; return false; }
        return true;
    }
    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string { return "MinLength"; }
}

class RangeValidator implements ValidatorInterface, NamedInterface {
    private string $error = "";
    public function __construct(private float $min, private float $max) {}
    public function validate(mixed $value): bool {
        if ($value < $this->min || $value > $this->max) { $this->error = "Не в диапазоне"; return false; }
        return true;
    }
    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string { return "Range"; }
}

class EmailValidator implements ValidatorInterface, NamedInterface {
    private string $error = "";
    public function validate(mixed $value): bool {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) { $this->error = "Некорректный email"; return false; }
        return true;
    }
    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string { return "Email"; }
}

function runValidation(array $validators, mixed $value): bool {
    echo "Проверка значения: " . (is_string($value) ? $value : json_encode($value)) . PHP_EOL;
    $allValid = true;
    foreach ($validators as $v) {
        $res = $v->validate($value);
        $status = $res ? "OK" : "Ошибка: " . $v->getErrorMessage();
        echo "[{$v->getName()}] {$status}" . PHP_EOL;
        if (!$res) $allValid = false;
    }
    return $allValid;
}

$validators = [new MinLengthValidator(5), new RangeValidator(18, 99), new EmailValidator()];
runValidation($validators, "ivan");
runValidation($validators, 25);
runValidation($validators, "test@mail.com");