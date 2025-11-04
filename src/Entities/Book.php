<?php
namespace Entities;

class Book extends Item {
    private array $authorIds;   // string[]
    private string $categoryId; // string
    private int $totalCopies;
    private int $availableCopies;

    public function __construct(
        string $id,
        string $title,
        array $authorIds,
        string $categoryId,
        int $totalCopies
    ) {
        parent::__construct($id, $title);
        $this->authorIds = $authorIds;
        $this->categoryId = $categoryId;
        $this->totalCopies = max(1, $totalCopies);
        $this->availableCopies = $this->totalCopies;
    }

    public function getAuthorIds(): array { return $this->authorIds; }
    public function setAuthorIds(array $ids): void { $this->authorIds = $ids; }

    public function getCategoryId(): string { return $this->categoryId; }
    public function setCategoryId(string $id): void { $this->categoryId = $id; }

    public function getTotalCopies(): int { return $this->totalCopies; }
    public function getAvailableCopies(): int { return $this->availableCopies; }

    public function borrowOne(): bool {
        if ($this->availableCopies <= 0) return false;
        $this->availableCopies--;
        return true;
    }
    public function returnOne(): void {
        if ($this->availableCopies < $this->totalCopies) $this->availableCopies++;
    }

    public function toArray(): array {
        return [
            'id' => $this->getId(),
            'title' => $this->getTitle(),
            'authorIds' => $this->authorIds,
            'categoryId' => $this->categoryId,
            'totalCopies' => $this->totalCopies,
            'availableCopies' => $this->availableCopies,
            '_type' => 'book'
        ];
    }

    public static function fromArray(array $a): self {
        $b = new self($a['id'], $a['title'], $a['authorIds'], $a['categoryId'], $a['totalCopies']);
        // sincroniza disponibles si vienen del repo
        if (isset($a['availableCopies'])) {
            while ($b->getAvailableCopies() > $a['availableCopies']) $b->borrowOne();
            while ($b->getAvailableCopies() < $a['availableCopies']) $b->returnOne();
        }
        return $b;
    }
}
