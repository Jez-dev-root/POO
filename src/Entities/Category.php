<?php
namespace Entities;

class Category {
    public function __construct(
        private string $id,
        private string $name
    ) {}
    public function getId(): string { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $n): void { $this->name = trim($n); }
    public function toArray(): array { return ['id'=>$this->id,'name'=>$this->name,'_type'=>'category']; }
    public static function fromArray(array $a): self { return new self($a['id'], $a['name']); }
}
