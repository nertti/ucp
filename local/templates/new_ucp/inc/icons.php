<?php

function ucpSiteIcon(string $name, string $width = '24', string $height = '24', string $style = ''): string
{
    static $local = [
        'akar-icons:book' => true,
        'akar-icons:circle-check-fill' => true,
        'basil:vk-solid' => true,
        'carbon:phone-filled' => true,
        'fa-brands:telegram-plane' => true,
        'famicons:flask-outline' => true,
        'fluent:arrow-sort-16-regular' => true,
        'fluent:fax-16-filled' => true,
        'formkit:instagram' => true,
        'hugeicons:stars' => true,
        'ic:baseline-mail' => true,
        'ic:baseline-tiktok' => true,
        'icon-park-outline:microscope-one' => true,
        'iconamoon:check-bold' => true,
        'lsicon:calendar-outline' => true,
        'lucide:arrow-right' => true,
        'lucide:atom' => true,
        'lucide:book-open' => true,
        'lucide:briefcase-business' => true,
        'lucide:chevron-down' => true,
        'lucide:chevron-left' => true,
        'lucide:chevron-right' => true,
        'lucide:chevron-up' => true,
        'lucide:clock' => true,
        'lucide:external-link' => true,
        'lucide:file-badge' => true,
        'lucide:hard-hat' => true,
        'lucide:lightbulb' => true,
        'lucide:play' => true,
        'lucide:search' => true,
        'lucide:settings' => true,
        'lucide:shield-check' => true,
        'lucide:users' => true,
        'lucide:x' => true,
        'mdi:eye' => true,
        'mdi:map-marker' => true,
        'mdi:mute' => true,
        'mdi:youtube' => true,
        'mynaui:lightning' => true,
        'octicon:unmute-16' => true,
        'reicon:gauge' => true,
        'solar:box-minimalistic-linear' => true,
        'solar:clipboard-check-linear' => true,
        'streamline-plump:graduation-cap' => true,
        'uix:chat-question' => true,
    ];
    $name = trim($name);
    $size = ' width="' . htmlspecialcharsbx($width) . '" height="' . htmlspecialcharsbx($height) . '"';
    $style = $style !== '' ? ' style="' . htmlspecialcharsbx($style) . '"' : '';
    if (!isset($local[$name])) {
        return '<iconify-icon icon="' . htmlspecialcharsbx($name) . '"' . $size . $style . ' aria-hidden="true"></iconify-icon>';
    }

    $url = '/local/templates/new_ucp/dist/img/site-icons.svg#' . $name;
    return '<svg class="site-icon"' . $size . $style . ' aria-hidden="true" focusable="false"><use href="'
        . $url . '"></use></svg>';
}

function ucpStoredIcon(string $markup): string
{
    if (!preg_match('~^\s*<iconify-icon\b([^>]*)>\s*</iconify-icon>\s*$~i', $markup, $tag)) {
        return $markup;
    }

    preg_match_all('~\b(icon|width|height|style)\s*=\s*(["\'])(.*?)\2~i', $tag[1], $matches, PREG_SET_ORDER);
    $attributes = [];
    foreach ($matches as $attribute) {
        $attributes[strtolower($attribute[1])] = $attribute[3];
    }

    if (!isset($attributes['icon'])) {
        return $markup;
    }

    $icon = ucpSiteIcon($attributes['icon'], $attributes['width'] ?? '24', $attributes['height'] ?? '24', $attributes['style'] ?? '');
    return str_starts_with($icon, '<svg') ? $icon : $markup;
}
