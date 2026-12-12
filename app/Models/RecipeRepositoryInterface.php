<?php

interface RecipeRepositoryInterface
{
    public function categories(): array;
    public function listByUser(int $userId): array;
    public function listPublic(int $limit = 6, int $offset = 0): array;
    public function countPublic(): int;
    public function searchAjax(string $term): array;
    public function find(int $id): ?array;
    public function ingredients(int $recipeId): array;
    public function findOrCreateIngredient(string $nombre): int;
    public function belongsToUser(int $recipeId, int $userId): bool;
    public function save(array $datos, array $ingredientes, ?int $id = null): bool;
    public function delete(int $id): bool;
    public function generalStats(): array;
    public function pending(): array;
    public function changeStatus(int $recipeId, string $newStatus): bool;
}
