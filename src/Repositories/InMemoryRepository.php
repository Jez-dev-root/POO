<?php
namespace Repositories;

use Contracts\RepositoryInterface;

class InMemoryRepository implements RepositoryInterface {
    protected array $items = []; // id => array data

    public function add(array $data): array {
        $this->items[$data['id']] = $data;
        return $data;
    }
    public function getById(string $id): ?array {
        return $this->items[$id] ?? null;
    }
    public function update(string $id, array $data): ?array {
        if (!isset($this->items[$id])) return null;
        $this->items[$id] = array_merge($this->items[$id], $data);
        return $this->items[$id];
    }
    public function delete(string $id): bool {
        if (!isset($this->items[$id])) return false;
        unset($this->items[$id]);
        return true;
    }
    public function all(): array { return array_values($this->items); }
    public function search(callable $predicate): array {
        return array_values(array_filter($this->items, $predicate));
    }
}
