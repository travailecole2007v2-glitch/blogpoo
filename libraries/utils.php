
<?php

/**
 * Affiche un template dans le layout principal.
 */
function render(string $path, array $variables = []): void
{
    extract($variables);

    ob_start();
    require $path;
    $pageContent = ob_get_clean();

    require 'templates/layout.html.php';
}

/**
 * Redirige vers une URL.
 */
function redirect(string $url): void
{
    header("Location: " . $url);
    exit();
}
