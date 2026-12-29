<?php

$editorControls = static function (
    string $entity,
    int $id
) use ($isAdmin): void {

    if (empty($isAdmin)) {
        return;
    }

    $editorPath = __DIR__ . '/editor-controls.php';

    echo '<div class="visual-editor-target"';
    echo ' data-entity="' . htmlspecialchars($entity, ENT_QUOTES, 'UTF-8') . '"';
    echo ' data-id="' . $id . '">';

    require $editorPath;

    echo '</div>';
};
