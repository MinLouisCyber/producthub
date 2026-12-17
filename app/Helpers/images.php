<?php
declare(strict_types=1);
function upload_product_image(?string $existing): ?string
{
    // Upload được kiểm tra MIME/nội dung/kích thước ở server; không tin tên file từ browser.
    if (empty($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
        return $existing;
    }
    $file = $_FILES['image'];
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('Ảnh tải lên phải nhỏ hơn hoặc bằng 2 MB.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $size = @getimagesize($file['tmp_name']);
    if (!isset($extensions[$mime]) || !$size || $size[0] > 8000 || $size[1] > 8000) {
        throw new InvalidArgumentException(
            'Chỉ nhận ảnh JPG, PNG hoặc WebP hợp lệ, tối đa 8000 × 8000 px.',
        );
    }
    $path = 'uploads/' . bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (
        !move_uploaded_file(
            $file['tmp_name'],
            PUBLIC_ROOT . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path),
        )
    ) {
        throw new RuntimeException('Chưa lưu được ảnh. Kiểm tra quyền ghi thư mục uploads.');
    }
    return $path;
}

function delete_uploaded_image(?string $path): void
{
    // Chỉ xóa ảnh uploads đúng mẫu và không còn sản phẩm tham chiếu; giữ ảnh seed/assets.
    if (
        $path &&
        preg_match('~^uploads/[a-f0-9]{32}\.(jpg|png|webp)$~', $path) &&
        !(new \App\Models\ProductModel(\App\Core\Database::connection()))->imageIsReferenced($path)
    ) {
        $file = PUBLIC_ROOT . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
        if (is_file($file)) {
            @unlink($file);
        }
    }
}
