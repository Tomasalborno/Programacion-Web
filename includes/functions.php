<?php

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function postField(string $name): string
{
    return (isset($_POST[$name]) && is_string($_POST[$name])) ? trim($_POST[$name]) : '';
}

function getField(string $name): string
{
    return (isset($_GET[$name]) && is_string($_GET[$name])) ? trim($_GET[$name]) : '';
}
