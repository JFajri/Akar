<?php
declare(strict_types=1);

/** Pustaka ikon garis minimalis (viewBox 0 0 64 64). Kunci disimpan di kolom `icon`. */
function icon_library(): array
{
    return [
        'oak'       => ['Daun ek',      '<path d="M32 8c9 7 15 15 15 25 0 3-1 6-2 8-3-2-6-3-9-3s-6 1-9 3c-1-2-2-5-2-8 0-10 6-18 15-25Z"/><path d="M32 22v28"/>'],
        'fern'      => ['Pakis',        '<path d="M32 54V14"/><path d="M32 18l-9-5M32 18l9-5M32 26l-10-5M32 26l10-5M32 34l-10-5M32 34l10-5M32 42l-9-5M32 42l9-5"/>'],
        'moss'      => ['Lumut',        '<circle cx="22" cy="40" r="10"/><circle cx="34" cy="34" r="13"/><circle cx="46" cy="42" r="9"/>'],
        'bluebell'  => ['Bunga lonceng','<path d="M32 56C30 40 34 26 30 12"/><path d="M26 16c0 4 3 6 6 6s6-2 6-6"/><path d="M17 27c0 4 3 6 6 6s6-2 6-6"/><path d="M33 21c0 4 3 6 6 6s6-2 6-6"/>'],
        'mushroom'  => ['Jamur',        '<path d="M14 30c0-10 8-16 18-16s18 6 18 16H14Z"/><path d="M24 30v14a8 8 0 0 0 16 0V30"/>'],
        'fox'       => ['Rubah',        '<path d="M18 40c-4-10 0-22 6-26l2 8 6-4 6 4 2-8c6 4 10 16 6 26"/><circle cx="26" cy="34" r="1.6" fill="currentColor"/><circle cx="38" cy="34" r="1.6" fill="currentColor"/><path d="M28 40c2 2 6 2 8 0"/>'],
        'deer'      => ['Rusa',         '<path d="M32 50V32"/><path d="M32 32l-8-16M24 16l-4-6M24 16l5-3"/><path d="M32 32l8-16M40 16l4-6M40 16l-5-3"/><circle cx="32" cy="34" r="1.5" fill="currentColor"/>'],
        'squirrel'  => ['Tupai',        '<circle cx="26" cy="34" r="8"/><path d="M40 44c10-2 14-14 8-22-4-5-10-4-10 2 4 0 6 4 4 8-2 3-6 4-9 2"/>'],
        'owl'       => ['Burung hantu', '<ellipse cx="32" cy="34" rx="14" ry="16"/><circle cx="26" cy="30" r="4"/><circle cx="38" cy="30" r="4"/><circle cx="26" cy="30" r="1.3" fill="currentColor"/><circle cx="38" cy="30" r="1.3" fill="currentColor"/><path d="M30 38l2 3 2-3"/>'],
        'hedgehog'  => ['Landak',       '<path d="M12 42c0-12 9-20 20-20s20 8 20 20"/><path d="M16 38l4-6M22 32l3-7M29 29l2-8M35 29l-2-8M42 32l-3-7M48 38l-4-6"/><circle cx="18" cy="42" r="1.3" fill="currentColor"/>'],
        'butterfly' => ['Kupu-kupu',    '<path d="M32 14v36"/><path d="M32 20c-6-12-22-10-20 2 2 10 14 12 20 6"/><path d="M32 20c6-12 22-10 20 2-2 10-14 12-20 6"/>'],
        'ladybird'  => ['Kepik',        '<circle cx="32" cy="36" r="14"/><path d="M32 22v28"/><circle cx="26" cy="32" r="1.6" fill="currentColor"/><circle cx="38" cy="32" r="1.6" fill="currentColor"/><circle cx="26" cy="42" r="1.6" fill="currentColor"/><circle cx="38" cy="42" r="1.6" fill="currentColor"/><circle cx="32" cy="14" r="5"/>'],
        'bee'       => ['Lebah',        '<ellipse cx="32" cy="34" rx="11" ry="14"/><path d="M23 28h18M23 34h18M23 40h18"/><path d="M22 24c-8-6-16-2-14 6M42 24c8-6 16-2 14 6"/><path d="M32 20v-8M28 14l4-4 4 4"/>'],
        'dragonfly' => ['Capung',       '<path d="M32 10v44"/><ellipse cx="18" cy="22" rx="14" ry="4" transform="rotate(-20 18 22)"/><ellipse cx="46" cy="22" rx="14" ry="4" transform="rotate(20 46 22)"/><ellipse cx="18" cy="34" rx="14" ry="4" transform="rotate(-20 18 34)"/><ellipse cx="46" cy="34" rx="14" ry="4" transform="rotate(20 46 34)"/>'],
        'canopy'    => ['Kanopi',       '<circle cx="18" cy="36" r="12"/><circle cx="32" cy="30" r="15"/><circle cx="46" cy="36" r="12"/><line x1="10" y1="48" x2="54" y2="48"/>'],
        'meadow'    => ['Padang rumput','<path d="M16 50V32c0-4 2-6 2-6s2 2 2 6v18"/><path d="M28 50V26c0-5 3-8 3-8s3 3 3 8v24"/><path d="M40 50V34c0-4 2-6 2-6s2 2 2 6v16"/><circle cx="50" cy="24" r="4"/>'],
        'floor'     => ['Lantai hutan', '<path d="M14 44c0-6 5-9 10-9s10 3 10 9H14Z"/><path d="M19 44v6a5 5 0 0 0 10 0v-6"/><path d="M40 46c6-4 12-2 14 2-6 3-12 1-14-2Z"/><circle cx="46" cy="30" r="1.4" fill="currentColor"/><circle cx="52" cy="36" r="1.4" fill="currentColor"/>'],
        'forest'    => ['Hutan',        '<path d="M18 50V38"/><path d="M10 38l8-10 8 10Z"/><path d="M12 30l6-8 6 8Z"/><path d="M14 22l4-6 4 6Z"/><path d="M44 50V42"/><path d="M36 42l8-9 8 9Z"/><path d="M38 35l6-7 6 7Z"/>'],
        'leaves'    => ['Rumpun daun',  '<path d="M22 46c-10-4-14-16-8-26 10 2 16 12 14 22-1 3-3 4-6 4Z"/><path d="M42 46c10-4 14-16 8-26-10 2-16 12-14 22 1 3 3 4 6 4Z"/><path d="M32 50c-6-6-6-16 0-24 6 8 6 18 0 24Z"/>'],
        'paw'       => ['Jejak kaki',   '<ellipse cx="32" cy="42" rx="12" ry="9"/><ellipse cx="18" cy="26" rx="5" ry="6"/><ellipse cx="30" cy="18" rx="5" ry="6.5"/><ellipse cx="42" cy="20" rx="5" ry="6"/><ellipse cx="50" cy="30" rx="4.5" ry="5.5"/>'],
    ];
}

function icon_valid(string $key): bool { return isset(icon_library()[$key]); }

/** Kunci tak dikenal jatuh ke 'leaves'; isi SVG berasal dari kode (bukan input pengguna). */
function icon_svg(string $key, string $class = 'art__icon'): string
{
    $lib = icon_library();
    $inner = ($lib[$key] ?? $lib['leaves'])[1];
    return '<svg class="' . e($class) . '" viewBox="0 0 64 64" fill="none" aria-hidden="true">' . $inner . '</svg>';
}

/** Blok ilustrasi: dua blob + ikon + daun/titik melayang. $i memvariasikan posisi aksen. */
function art_block(string $icon, int $i = 0, string $extra = ''): string
{
    $leaf = $i % 2 ? 'pos-br' : 'pos-tl';
    $dot  = $i % 2 ? 'pos-ml' : 'pos-tr';
    return '<div class="art ' . e($extra) . '" aria-hidden="true">'
        . '<div class="art__blob art__blob--a"></div><div class="art__blob art__blob--b"></div>'
        . icon_svg($icon)
        . '<span class="art__leaf ' . $leaf . '"></span><span class="art__dot ' . $dot . '"></span></div>';
}
