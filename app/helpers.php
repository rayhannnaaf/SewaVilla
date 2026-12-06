<?php

if (! function_exists('rupiah')) {
    function rupiah($n): string
    {
        return 'Rp ' . number_format((int) $n, 0, ',', '.');
    }
}