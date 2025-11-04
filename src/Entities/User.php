<?php
namespace Entities;

class User {
    public function __construct(
        private string $id,
        private string $name
    ) {}
    public function getId(): string { return $this->id; }
    public function getName(): string { return $this->name; }
    public function toArray(): array { return ['id'=>$this->id,'name'=>$this->name,'_type'=>'user']; }
    public static function fromArray(array $a): self { return new self($a['id'], $a['name']); }
}
