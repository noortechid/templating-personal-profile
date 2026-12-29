<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Profile
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

public function getProfile(): ?array
{
    $sql = "SELECT * FROM profile ORDER BY id ASC LIMIT 1";

    $stmt = $this->db->query($sql);
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$profile) {
        return null;
    }

    $profile['about_content'] = json_decode(
        $profile['about_content'] ?? '[]',
        true
    ) ?? [];

    $profile['hero_stats'] = json_decode(
        $profile['hero_stats'] ?? '[]',
        true
    ) ?? [];

    $profile['hero_headline'] = json_decode(
        $profile['hero_headline'] ?? '{}',
        true
    ) ?? [];

    $profile['current_focus'] = json_decode(
        $profile['current_focus'] ?? '{}',
        true
    ) ?? [];

    return $profile;
}

    public function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE profile
            SET
                full_name = :full_name,
                brand_name = :brand_name,
                headline = :headline,
                short_bio = :short_bio,
                about = :about,
                photo_path = :photo_path,
                location = :location,
                email = :email,
                availability = :availability
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'full_name' => $data['full_name'],
            'brand_name' => $data['brand_name'],
            'headline' => $data['headline'],
            'short_bio' => $data['short_bio'],
            'about' => $data['about'],
            'photo_path' => $data['photo_path'],
            'location' => $data['location'],
            'email' => $data['email'],
            'availability' => $data['availability'],
        ]);
    }

public function updateField(int $id, string $field, string $value): bool
{
    $allowedFields = [
        'short_bio',
        'about',
    ];

    if (!in_array($field, $allowedFields, true)) {
        return false;
    }

    $db = \App\Core\Database::connect();

    $sql = "UPDATE profile SET `$field` = :value WHERE id = :id";

    $stmt = $db->prepare($sql);

    return $stmt->execute([
        'value' => $value,
        'id' => $id,
    ]);
}

public function updatePhotoPath(int $id, string $photoPath): bool
{
    $db = \App\Core\Database::connect();

    $stmt = $db->prepare("
        UPDATE profile
        SET photo_path = :photo_path
        WHERE id = :id
    ");

    return $stmt->execute([
        'photo_path' => $photoPath,
        'id' => $id,
    ]);
}

public function updateHeroStats(int $id, array $stats): bool
{
    $sql = "
        UPDATE profile
        SET hero_stats = :hero_stats
        WHERE id = :id
    ";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        'hero_stats' => json_encode(
            $stats,
            JSON_UNESCAPED_UNICODE
        ),
        'id' => $id,
    ]);
}

public function createHeroStat(int $id, array $stat): bool
{
    $profile = $this->getProfile();

    if (!$profile || $profile['id'] != $id) {
        return false;
    }

    $stats = $profile['hero_stats'];

    $stats[] = [
        'value' => $stat['value'],
        'label' => $stat['label'],
    ];

    return $this->updateHeroStats($id, $stats);
}

public function deleteHeroStat(int $id, int $index): bool
{
    $profile = $this->getProfile();

    if (!$profile || $profile['id'] != $id) {
        return false;
    }

    $stats = $profile['hero_stats'];

    if (!isset($stats[$index])) {
        return false;
    }

    array_splice($stats, $index, 1);

    return $this->updateHeroStats($id, $stats);
}

public function updateHeroStat(int $id, int $index, array $stat): bool
{
    $profile = $this->getProfile();

    if (!$profile || (int) $profile['id'] !== $id) {
        return false;
    }

    $stats = $profile['hero_stats'];

    if (!isset($stats[$index])) {
        return false;
    }

    $stats[$index] = [
        'value' => $stat['value'],
        'label' => $stat['label'],
    ];

    return $this->updateHeroStats($id, $stats);
}

public function updateHeroHeadline(int $id, array $headline): bool
{
    $sql = "
        UPDATE profile
        SET hero_headline = :hero_headline
        WHERE id = :id
    ";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        'hero_headline' => json_encode(
            $headline,
            JSON_UNESCAPED_UNICODE
        ),
        'id' => $id,
    ]);
}

public function updateCurrentFocus(int $id, array $data): bool
{
    $sql = "
        UPDATE profile
        SET current_focus = :current_focus
        WHERE id = :id
    ";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        'current_focus' => json_encode(
            $data,
            JSON_UNESCAPED_UNICODE
        ),
        'id' => $id,
    ]);
}

}
