<?php
namespace Entities;

class Loan {
    public function __construct(
        private string $id,
        private string $bookId,
        private string $userId,
        private string $dateOut,
        private ?string $dateDue = null,
        private ?string $returnedAt = null
    ) {}
    public function getId(): string { return $this->id; }
    public function getBookId(): string { return $this->bookId; }
    public function getUserId(): string { return $this->userId; }
    public function isReturned(): bool { return $this->returnedAt !== null; }
    public function markReturned(string $when): void { $this->returnedAt = $when; }

    public function toArray(): array {
        return [
            'id'=>$this->id,'bookId'=>$this->bookId,'userId'=>$this->userId,
            'dateOut'=>$this->dateOut,'dateDue'=>$this->dateDue,'returnedAt'=>$this->returnedAt,'_type'=>'loan'
        ];
    }
    public static function fromArray(array $a): self {
        return new self($a['id'],$a['bookId'],$a['userId'],$a['dateOut'],$a['dateDue']??null,$a['returnedAt']??null);
    }
}
