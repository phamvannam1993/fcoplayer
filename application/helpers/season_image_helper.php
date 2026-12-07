<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function local_season_image($season, $defaultSeasonImage)
{
    $seasonImageDirectory = '/assets/images/cards/';
    foreach (['short_name', 'slug'] as $field) {
        $code = preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($season[$field] ?? '')));
        $code = trim($code, '-');
        if ($code === '') {
            continue;
        }

        foreach (array_unique([$code, str_replace('-', '', $code)]) as $filename) {
            $image = $seasonImageDirectory . $filename . '-logo.webp';
            if (is_file(rtrim(FCPATH, '/') . $image)) {
                return $image;
            }
        }
    }

    return $defaultSeasonImage;
}
