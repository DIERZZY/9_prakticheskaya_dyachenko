<?php
trait HtmlRenderTrait {
    public function render(array $data): string { return "<p>" . implode("</p><p>", $data) . "</p>"; }
    public function getFormat(): string { return "HTML"; }
}

trait PlainRenderTrait {
    public function render(array $data): string { return implode("\n", $data); }
    public function getFormat(): string { return "Plain text"; }
}

trait IdentifiableTrait {
    abstract public function getId(): int;
    public function getLabel(): string { return "Объект#" . $this->getId(); }
}

class Document {
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;
        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;
        IdentifiableTrait::getLabel as private;
    }
    
    public function __construct(private int $id) {}
    
    public function getId(): int { return $this->id; }
    
    public function printLabel(): void { echo $this->getLabel() . PHP_EOL; }
}

//почему без insteadof не скомпилируется: два трейта имеют методы с одинаковыми именами, php не знает какой из них выбрать по умолчанию
//почему трейт может иметь абстрактный метод: трейт требует от класса, который его подключает, обязательно реализовать этот метод

$doc = new Document(42);
echo $doc->render(["Строка 1", "Строка 2"]) . PHP_EOL;
echo $doc->renderPlain(["Строка 1", "Строка 2"]) . PHP_EOL;
echo $doc->getFormat() . PHP_EOL;
echo $doc->getPlainFormat() . PHP_EOL;
$doc->printLabel();