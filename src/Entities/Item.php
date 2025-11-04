<?php
namespace Entities;

abstract class Item {
    protected string $id;
    protected string $title;

    public function __construct(string $id, string $title) {
        $this->id = $id;
        $this->setTitle($title);
    }
    public function getId(): string { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): void {
        $this->title = trim($title);
    }
}
