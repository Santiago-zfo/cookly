<?php

interface UserRepositoryInterface
{
    public function create(string $nombre, string $correo, string $password): bool;
    public function findByEmail(string $correo): ?array;
    public function findById(int $id): ?array;
    public function verifyCredentials(string $correo, string $password): ?array;
    public function updateProfile(int $id, string $nombre, string $correo, string $avatar, string $bio): bool;
    public function updatePassword(int $id, string $nuevaPassword): bool;
    public function stats(int $id): array;
    public function delete(int $id): bool;
}
