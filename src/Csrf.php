<?php

declare(strict_types=1);

/** Protection against cross-site request forgery and double submission. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('Your session expired or the form was not valid. Go back, reload the page and try again.');
    }
}

/** A single-use token for one form, so a double click cannot create two records. */
function form_token(): string
{
    $token = bin2hex(random_bytes(16));
    $_SESSION['form_tokens'][$token] = true;
    return $token;
}

function use_form_token(?string $token): bool
{
    if ($token === null || empty($_SESSION['form_tokens'][$token])) {
        return false;
    }
    unset($_SESSION['form_tokens'][$token]);
    return true;
}
