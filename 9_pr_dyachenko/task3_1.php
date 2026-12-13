<?php
trait DiscountableTrait {
    protected float $discountPercent = 0;
    
    abstract public function getBasePrice(): float;
    
    public function setDiscount(float $percent): void {
        if ($percent < 0 || $percent > 90) throw new InvalidArgumentException("Скидка от 0 до 90");
        $this->discountPercent = $percent;
    }
    
    public function getFinalPrice(): float { 
        return $this->getBasePrice() * (1 - $this->discountPercent / 100); 
    }
    
    public function getDiscountInfo(): string {
        return sprintf("Скидка %.0f%%: %.2f руб. → %.2f руб.", $this->discountPercent, $this->getBasePrice(), $this->getFinalPrice());
    }
}

class Course {
    use DiscountableTrait;
    public function __construct(private float $basePrice) {}
    public function getBasePrice(): float { return $this->basePrice; }
}

class Subscription {
    use DiscountableTrait;
    public function __construct(private float $monthlyPrice, private int $months) {}
    public function getBasePrice(): float { return $this->monthlyPrice * $this->months; }
}

$course = new Course(1000);
$sub = new Subscription(500, 12);

$course->setDiscount(15);
$sub->setDiscount(10);

echo $course->getDiscountInfo() . PHP_EOL;
echo $sub->getDiscountInfo() . PHP_EOL;

try { 
    $course->setDiscount(95); 
} catch (InvalidArgumentException $e) { 
    echo "Ошибка: " . $e->getMessage() . PHP_EOL; 
}

print_r(class_uses($course));
print_r(class_uses($sub));