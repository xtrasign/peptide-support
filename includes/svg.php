<?php
declare(strict_types=1);

function ps_logo_mark(string $class = 'brand__mark'): string
{
    return '<svg class="' . e($class) . '" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
        . '<polygon points="18,2 31,18 18,34 5,18" fill="#181229" stroke="#B89CFF" stroke-width="1.35"/>'
        . '<polygon points="18,2 31,18 18,21" fill="#6D38E8" fill-opacity="0.72"/>'
        . '<polygon points="18,2 5,18 18,21" fill="#B89CFF" fill-opacity="0.34"/>'
        . '<polygon points="18,21 31,18 18,34" fill="#46209E" fill-opacity="0.88"/>'
        . '<line x1="18" y1="2" x2="18" y2="34" stroke="#E5DCFF" stroke-opacity="0.45" stroke-width="1"/>'
        . '<line x1="5" y1="18" x2="31" y2="18" stroke="#E5DCFF" stroke-opacity="0.32" stroke-width="1"/>'
        . '</svg>';
}

function ps_arrow_icon(string $class = 'btn__arrow'): string
{
    return '<svg class="' . e($class) . '" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
        . '<path d="M3 8H13M13 8L8.75 3.75M13 8L8.75 12.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>'
        . '</svg>';
}

function ps_check_icon(string $class = 'ico-check'): string
{
    return '<svg class="' . e($class) . '" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
        . '<path d="M3.5 8.2L6.6 11.3L12.7 4.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>'
        . '</svg>';
}
