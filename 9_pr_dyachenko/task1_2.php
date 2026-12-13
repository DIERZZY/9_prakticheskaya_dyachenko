<?php
abstract class Product {
    public function __construct(protected string $title, protected float $price) {}
    
    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;
    
    public function getTotalPrice(): float {
        return $this->price + $this->getDeliveryCost();
    }
    public function getTitle(): string { return $this->title; }
    public function getPrice(): float { return $this->price; }
}

class Book extends Product {
    public function getDeliveryCost(): float { return $this->price >= 1000 ? 0 : 300; }
    public function getCategory(): string { return "Книги"; }
}

class Appliance extends Product {
    public function getDeliveryCost(): float { return max($this->price * 0.05, 500); }
    public function getCategory(): string { return "Бытовая техника"; }
}

class DigitalProduct extends Product {
    public function getDeliveryCost(): float { return 0; }
    public function getCategory(): string { return "Цифровой товар"; }
}

function printCart(array $products): void {
    $total = 0;
    foreach ($products as $p) {
        $del = $p->getDeliveryCost();
        $tot = $p->getTotalPrice();
        $total += $tot;
        echo "{$p->getTitle()} | {$p->getCategory()} | Цена: {$p->getPrice()} | Доставка: {$del} | Итог: {$tot}" . PHP_EOL;
    }
    echo "Общая сумма корзины: {$total}" . PHP_EOL;
}

$cart = [
    new Book("PHP для чайников", 800), 
    new Appliance("Холодильник", 30000), 
    new DigitalProduct("Курс PHP", 5000)
];
printCart($cart);