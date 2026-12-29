<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Models\Profile;

class ProfileController
{
    public function update(): void
    {
        header('Content-Type: application/json');

        // Authentication
        if (!Auth::check()) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Unauthorized.',
            ]);

            return;
        }

        // CSRF verification
        if (!Csrf::verify($_POST['_token'] ?? null)) {
            http_response_code(403);

            echo json_encode([
                'success' => false,
                'message' => 'Invalid CSRF token.',
            ]);

            return;
        }

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $field = $_POST['field'] ?? '';
        $value = trim($_POST['value'] ?? '');

        if (!$id || $id < 1) {
            http_response_code(422);

            echo json_encode([
                'success' => false,
                'message' => 'Invalid profile ID.',
            ]);

            return;
        }

        if (!in_array($field, ['short_bio', 'about'], true)) {
            http_response_code(422);

            echo json_encode([
                'success' => false,
                'message' => 'Invalid field.',
            ]);

            return;
        }

        if ($value === '' || mb_strlen($value) > 2000) {
            http_response_code(422);

            echo json_encode([
                'success' => false,
                'message' => 'Content must contain 1–2000 characters.',
            ]);

            return;
        }

        try {
            $profile = new Profile();

            $updated = $profile->updateField(
                $id,
                $field,
                $value
            );

            if (!$updated) {
                http_response_code(500);

                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update profile.',
                ]);

                return;
            }

            echo json_encode([
                'success' => true,
                'message' => 'Profile updated successfully.',
                'field' => $field,
                'value' => $value,
            ]);

        } catch (\Throwable $e) {
            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'An internal error occurred.',
            ]);
        }
    }

public function uploadPhoto(): void
{
    header('Content-Type: application/json');

    if (!Auth::check()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized.'
        ]);
        return;
    }

    if (!Csrf::verify($_POST['_token'] ?? null)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid CSRF token.'
        ]);
        return;
    }

    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || !isset($_FILES['photo'])) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid upload data.'
        ]);
        return;
    }

    $file = $_FILES['photo'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Upload failed.'
        ]);
        return;
    }

    // Maksimal 2 MB.
    if ($file['size'] > 2 * 1024 * 1024) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Maximum file size is 2 MB.'
        ]);
        return;
    }

    // Validasi MIME berdasarkan isi file.
    $finfo = new \finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedTypes[$mime])) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Only JPG, PNG, and WEBP are allowed.'
        ]);
        return;
    }

    // Pastikan file benar-benar gambar.
    if (@getimagesize($file['tmp_name']) === false) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid image file.'
        ]);
        return;
    }

    $uploadDirectory = dirname(__DIR__, 2) . '/public/uploads/profile/';

    if (!is_dir($uploadDirectory)) {
        if (!mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Cannot create upload directory.'
            ]);
            return;
        }
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];
    $destination = $uploadDirectory . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to save image.'
        ]);
        return;
    }

    $photoPath = 'uploads/profile/' . $filename;

    try {
        $profile = new \App\Models\Profile();

        if (!$profile->updatePhotoPath($id, $photoPath)) {
            throw new \RuntimeException('Database update failed.');
        }

        echo json_encode([
            'success' => true,
            'message' => 'Profile photo updated.',
            'photo_path' => '/' . $photoPath
        ]);

    } catch (\Throwable $e) {
        if (is_file($destination)) {
            unlink($destination);
        }

        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update profile photo.'
        ]);
    }
}

private function authorizeHeroStats(): void
{
    header('Content-Type: application/json');

    if (!\App\Core\Auth::check()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized.'
        ]);
        exit;
    }

    if (!\App\Core\Csrf::verify($_POST['_token'] ?? null)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid CSRF token.'
        ]);
        exit;
    }
}

private function validateHeroStat(): array
{
    $value = trim($_POST['value'] ?? '');
    $label = trim($_POST['label'] ?? '');

    if ($value === '' || $label === '') {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Value and label are required.'
        ]);
        exit;
    }

    if (mb_strlen($value) > 50 || mb_strlen($label) > 100) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Input is too long.'
        ]);
        exit;
    }

    return [
        'value' => $value,
        'label' => $label,
    ];
}

public function storeHeroStat(): void
{
    $this->authorizeHeroStats();

    $data = $this->validateHeroStat();

    $id = filter_var(
        $_POST['id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid profile ID.'
        ]);
        return;
    }

    $success = (new \App\Models\Profile())
        ->createHeroStat($id, $data);

    echo json_encode([
        'success' => $success,
        'message' => $success
            ? 'Statistic added successfully.'
            : 'Failed to add statistic.'
    ]);
}

public function editHeroStat(): void
{
    $this->authorizeHeroStats();

    $data = $this->validateHeroStat();

    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $index = filter_var($_POST['index'] ?? null, FILTER_VALIDATE_INT);

    if ($id === false || $id < 1 || $index === false || $index < 0) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid statistic data.'
        ]);
        return;
    }

    $success = (new \App\Models\Profile())
        ->updateHeroStat($id, $index, $data);

    echo json_encode([
        'success' => $success,
        'message' => $success
            ? 'Statistic updated successfully.'
            : 'Failed to update statistic.'
    ]);
}

public function deleteHeroStat(): void
{
    $this->authorizeHeroStats();

    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $index = filter_var($_POST['index'] ?? null, FILTER_VALIDATE_INT);

    if ($id === false || $id < 1 || $index === false || $index < 0) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid statistic data.'
        ]);
        return;
    }

    $success = (new \App\Models\Profile())
        ->deleteHeroStat($id, $index);

    echo json_encode([
        'success' => $success,
        'message' => $success
            ? 'Statistic deleted successfully.'
            : 'Failed to delete statistic.'
    ]);
}


public function updateHeroHeadline(): void
{
    header('Content-Type: application/json');

    if (!Auth::check()) {
        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized.'
        ]);

        return;
    }

    if (!Csrf::verify($_POST['_token'] ?? null)) {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid CSRF token.'
        ]);

        return;
    }

    $id = filter_var(
        $_POST['id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1) {
        http_response_code(422);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid profile ID.'
        ]);

        return;
    }

    // Ambil input headline.
    $input = trim($_POST['headline'] ?? '');

    // Pisahkan menjadi tiga kata.
    $words = preg_split(
        '/\s+/',
        $input,
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    if (count($words) !== 3) {
        http_response_code(422);

        echo json_encode([
            'success' => false,
            'message' => 'Headline harus terdiri dari tepat 3 kata.'
        ]);

        return;
    }

    // Pisahkan suffix dari kata terakhir.
    $lastWord = $words[2];
    $suffix = '';

    if (preg_match('/[.!?]$/u', $lastWord)) {
        $suffix = mb_substr($lastWord, -1);
        $lastWord = mb_substr($lastWord, 0, -1);
    }

    if ($lastWord === '') {
        http_response_code(422);

        echo json_encode([
            'success' => false,
            'message' => 'Kata ketiga tidak boleh kosong.'
        ]);

        return;
    }

    // Susun data headline.
    $headline = [
        'line_1' => $words[0],
        'line_2' => $words[1],
        'line_3' => $lastWord,
        'suffix' => $suffix,
    ];

    try {
        // Simpan ke database.
        $success = (new Profile())->updateHeroHeadline(
            (int) $id,
            $headline
        );

        if (!$success) {
            http_response_code(500);
        }

        echo json_encode([
            'success' => $success,
            'message' => $success
                ? 'Headline updated successfully.'
                : 'Failed to update headline.'
        ]);

    } catch (\Throwable $e) {
        http_response_code(500);

        error_log($e->getMessage());

        echo json_encode([
            'success' => false,
            'message' => 'An internal error occurred.'
        ]);
    }
}

public function updateCurrentFocus(): void
{
    header('Content-Type: application/json');

    if (!Auth::check()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized.'
        ]);
        return;
    }

    if (!Csrf::verify($_POST['_token'] ?? null)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid CSRF token.'
        ]);
        return;
    }

    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid profile ID.'
        ]);
        return;
    }

    $data = [
        'label' => trim($_POST['label'] ?? ''),
        'content' => trim($_POST['content'] ?? ''),
    ];

    if (
        $data['label'] === '' ||
        $data['content'] === '' ||
        mb_strlen($data['label']) > 50 ||
        mb_strlen($data['content']) > 100
    ) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Both fields are required. Maximum 50 and 100 characters.'
        ]);
        return;
    }

    try {
        $success = (new Profile())->updateCurrentFocus(
            (int) $id,
            $data
        );

        if (!$success) {
            http_response_code(500);
        }

        echo json_encode([
            'success' => $success,
            'message' => $success
                ? 'Current focus updated successfully.'
                : 'Failed to update current focus.'
        ]);

    } catch (\Throwable $e) {
        http_response_code(500);
        error_log($e->getMessage());

        echo json_encode([
            'success' => false,
            'message' => 'An internal error occurred.'
        ]);
    }
}

}
