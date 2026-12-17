<?php
declare(strict_types=1);

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = compact('type', 'message');
}

function old(string $key, $default = '')
{
    return $_SESSION['form_old'][$key] ?? $default;
}

function field_error(string $key): string
{
    return $_SESSION['form_errors'][$key] ?? '';
}

function text_length(string $text): int
{
    return mb_strlen($text, 'UTF-8');
}

function positive_int(mixed $value, int $min = 0, int $max = 10000000): ?int
{
    $result = filter_var($value, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $min, 'max_range' => $max],
    ]);
    return $result === false ? null : (int) $result;
}

function invalid_form(array $errors, string $target): void
{
    $values = $_POST;
    unset(
        $values['csrf'],
        $values['password'],
        $values['password_confirm'],
        $values['current_password'],
        $values['new_password'],
    );
    $_SESSION['form_old'] = $values;
    $_SESSION['form_errors'] = $errors;
    flash('error', 'Có thông tin chưa hợp lệ. Vui lòng kiểm tra các ô được đánh dấu.');
    redirect($target);
}
