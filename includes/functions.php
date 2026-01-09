<?php
/**
 * Hàm lấy danh sách hình ảnh từ thư mục
 */
function getImagesFromFolder($folder = 'assets/images', $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif']) {
    $images = [];
    if (is_dir($folder)) {
        $files = scandir($folder);
        foreach ($files as $file) {
            if ($file != '.' && $file != '..' && $file != '.gitkeep') {
                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($extension, $allowedExtensions)) {
                    $images[] = $folder . '/' . $file;
                }
            }
        }
    }
    return $images;
}

/**
 * Hàm lấy hình ảnh theo index
 */
function getImageByIndex($index = 0, $folder = 'assets/images') {
    $images = getImagesFromFolder($folder);
    if (isset($images[$index])) {
        return $images[$index];
    }
    return null;
}
?>
