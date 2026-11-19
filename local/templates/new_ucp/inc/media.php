<?php

function ucpResponsiveImage($file, array $widths, string $sizes, string $alt, array $attributes = [], bool $defer = false): string
{
    if (!is_array($file)) {
        $file = $file ? CFile::GetFileArray((int)$file) : false;
    }
    $source = $file['SRC'] ?? $file['ORIGIN_SRC'] ?? '';
    if ($source === '') {
        return '';
    }

    $originalWidth = (int)($file['WIDTH'] ?? 0);
    $originalHeight = (int)($file['HEIGHT'] ?? 0);
    $variants = [];

    $extension = strtolower(pathinfo($file['FILE_NAME'] ?? '', PATHINFO_EXTENSION));
    if ($originalWidth && $originalHeight && in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        foreach ($widths as $width) {
            if ($width >= $originalWidth) {
                $variants[$originalWidth] = $source;
                break;
            }
            $image = CFile::ResizeImageGet($file, [
                'width' => $width,
                'height' => (int)ceil($originalHeight * $width / $originalWidth),
            ], BX_RESIZE_IMAGE_PROPORTIONAL, true, false, false, 80);
            if (!empty($image['src']) && !empty($image['width']) && (int)$image['width'] < $originalWidth) {
                $variants[(int)$image['width']] = $image['src'];
            }
        }
    }

    $imageAttributes = $attributes + [
        'loading' => 'lazy',
        'decoding' => 'async',
        'alt' => $alt,
        'src' => $variants ? end($variants) : $source,
    ];
    if ($originalWidth && $originalHeight) {
        $imageAttributes['width'] = $originalWidth;
        $imageAttributes['height'] = $originalHeight;
    }
    if (count($variants) > 1) {
        $srcset = [];
        foreach ($variants as $width => $path) {
            $srcset[] = $path . ' ' . $width . 'w';
        }
        $imageAttributes['srcset'] = implode(', ', $srcset);
        $imageAttributes['sizes'] = $sizes;
    }

    $render = static function (array $attributes): string {
        $html = '<img';
        foreach ($attributes as $name => $value) {
            $html .= ' ' . $name . '="' . htmlspecialcharsbx((string)$value) . '"';
        }
        return $html . '>';
    };
    if (!$defer) {
        return $render($imageAttributes);
    }

    $deferredAttributes = $imageAttributes;
    foreach (['src', 'srcset', 'sizes'] as $name) {
        if (isset($deferredAttributes[$name])) {
            $deferredAttributes['data-media-' . $name] = $deferredAttributes[$name];
            unset($deferredAttributes[$name]);
        }
    }
    return $render($deferredAttributes) . '<noscript>' . $render($imageAttributes) . '</noscript>';
}
