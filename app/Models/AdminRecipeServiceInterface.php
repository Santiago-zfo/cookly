<?php

interface AdminRecipeServiceInterface
{
    public function catalogs(): array;
    public function statistics(): array;
    public function listing(array $filters): array;
    public function recipe(int $id, bool $lock = false): ?array;
    public function ingredients(int $id, bool $lock = false): array;
    public function changeState(int $id, string $state, string $version): void;
    public function prepareDelete(int $id): array;
    public function delete(int $id, string $nonce): void;
    public function validateRecipe(array $input): array;
    public function saveRecipe(int $id, array $data, string $version, array $files): void;
}
