<?php

namespace App\Support;

/**
 * Shrinks website images so pages load fast (added 2026-12-11).
 * Used by the admin uploads (slider, events, gallery) and by the one-time clean-up of existing images.
 *
 * shrink(): resizes a JPG/PNG/WEBP in place so it is no bigger than $max x $max pixels, applies the
 * phone-photo rotation (EXIF), and re-saves it compressed. Keeps the file only if it got smaller.
 * PNGs without transparency (photos) can be turned into JPG with $pngToJpg; the new path is returned.
 */
class ImageOptimizer
{
    public static function shrink(string $path, int $max = 1920, int $quality = 82, bool $pngToJpg = false): string
    {
        if (! is_file($path) || ! function_exists('imagecreatetruecolor')) {
            return $path;
        }
        $info = @getimagesize($path);
        if (! $info) {
            return $path;
        }
        [$w, $h, $type] = $info;

        $src = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default        => false,
        };
        if (! $src) {
            return $path;
        }

        // Phone photos: turn the pixels the way the camera meant (re-saving drops the EXIF tag)
        if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $o = (int) (@exif_read_data($path)['Orientation'] ?? 1);
            $angle = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
            if ($angle) {
                $src = imagerotate($src, $angle, 0);
                [$w, $h] = [imagesx($src), imagesy($src)];
            }
        }

        $scale = min(1, $max / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        $isPng = $type === IMAGETYPE_PNG;
        $toJpg = $isPng && $pngToJpg && ! self::hasTransparency($src, $w, $h);

        $dst = imagecreatetruecolor($nw, $nh);
        if ($isPng && ! $toJpg) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        } else {
            imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        }
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        $out = $toJpg ? preg_replace('/\.png$/i', '.jpg', $path) : $path;
        $tmp = $out . '.tmp';
        $ok = match (true) {
            $toJpg || $type === IMAGETYPE_JPEG => imagejpeg($dst, $tmp, $quality),
            $type === IMAGETYPE_WEBP           => imagewebp($dst, $tmp, $quality),
            default                            => imagepng($dst, $tmp, 9),
        };
        imagedestroy($src);
        imagedestroy($dst);

        if (! $ok || ! is_file($tmp)) {
            @unlink($tmp);
            return $path;
        }
        // Same name and not smaller: keep the original
        if ($out === $path && filesize($tmp) >= filesize($path)) {
            @unlink($tmp);
            return $path;
        }
        rename($tmp, $out);
        if ($out !== $path) {
            @unlink($path);
        }
        return $out;
    }

    // True if any pixel (checked on a grid) is see-through
    private static function hasTransparency($img, int $w, int $h): bool
    {
        $step = max(1, (int) (min($w, $h) / 60));
        for ($x = 0; $x < $w; $x += $step) {
            for ($y = 0; $y < $h; $y += $step) {
                if (((imagecolorat($img, $x, $y) >> 24) & 0x7F) > 0) {
                    return true;
                }
            }
        }
        // the corners matter most for logos / cut-outs
        foreach ([[0, 0], [$w - 1, 0], [0, $h - 1], [$w - 1, $h - 1]] as [$x, $y]) {
            if (((imagecolorat($img, $x, $y) >> 24) & 0x7F) > 0) {
                return true;
            }
        }
        return false;
    }
}
