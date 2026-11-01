<?php

declare(strict_types=1);

/** Escape text for safe output in HTML. */
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function flash(?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return null;
    }
    $stored = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $stored;
}

function render_header(string $title): void
{
    $user = current_user();
    require __DIR__ . '/views/header.php';
}

function render_footer(): void
{
    require __DIR__ . '/views/footer.php';
}

function status_badge(string $status): string
{
    return '<span class="badge badge-' . e(strtolower($status)) . '">' . e($status) . '</span>';
}
