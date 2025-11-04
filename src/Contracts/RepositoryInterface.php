<?php
namespace Contracts;

interface RepositoryInterface {
    public function add(array $data): array;
    public function getById(string $id): ?array;
    public function update(string $id, array $data): ?array;
    public function delete(string $id): bool;
    public function all(): array;
    public function search(callable $predicate): array;
}
