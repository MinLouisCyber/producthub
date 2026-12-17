<?php
declare(strict_types=1);

/*
 * AJAX luôn nhận JSON có success, message và new_quantity; HTTP status cho biết
 * request thành công hay lỗi để fetch không nhầm lỗi backend với dữ liệu hợp lệ.
 */
function json_response(
    bool $success,
    string $message,
    ?int $newQuantity,
    int $status = 200,
    array $extra = [],
): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(
        array_merge(
            [
                'success' => $success,
                'message' => $message,
                'new_quantity' => $newQuantity,
            ],
            $extra,
        ),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
    );
    exit();
}

function expects_json(): bool
{
    return strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest' ||
        str_contains(strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? '')), 'application/json');
}
