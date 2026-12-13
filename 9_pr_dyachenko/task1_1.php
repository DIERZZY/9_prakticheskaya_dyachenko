<?php
abstract class Figure {
    abstract public function area(): float;
    abstract public function perimeter(): float;
    
    public function info(): string {
        return sprintf("[%s]: S=%.2f, P=%.2f", static::class, $this->area(), $this->perimeter());
    }
    
    public static function compareByArea(Figure $a, Figure $b): int {
        return $a->area() <=> $b->area();
    }
}

class Square extends Figure {
    public function __construct(private float $side) {}
    public function area(): float { return $this->side ** 2; }
    public function perimeter(): float { return 4 * $this->side; }
}

class Triangle extends Figure {
    public function __construct(private float $a, private float $b, private float $c) {}
    public function area(): float {
        $p = ($this->a + $this->b + $this->c) / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }
    public function perimeter(): float { return $this->a + $this->b + $this->c; }
}

class Circle extends Figure {
    public function __construct(private float $radius) {}
    public function area(): float { return M_PI * $this->radius ** 2; }
    public function perimeter(): float { return 2 * M_PI * $this->radius; }
}

// $f = new Figure(); //ошибка: нельзя создать экземпляр абстрактного класса

$figures = [new Circle(5), new Square(4), new Triangle(3, 4, 5)];
usort($figures, ['Figure', 'compareByArea']);

foreach ($figures as $fig) {
    echo $fig->info() . PHP_EOL;
}