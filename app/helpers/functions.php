<?php

function redirect($url)
{
    header("Location: $url");
    exit();
}

function base_url($path = '')
{
    return 'http://localhost/SIAKAD_KAMPUS/' . ltrim($path, '/');
}

function sanitize($data)
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function old($key)
{
    return $_POST[$key] ?? '';
}

function dd($data)
{
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    die();
}