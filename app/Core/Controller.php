<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    // Nếu ghi dữ liệu thất bại, trả về đúng biểu mẫu và dọn ảnh vừa tải lên.
    public string $target = 'index.php?route=products';
    public ?string $uploaded = null;
}
