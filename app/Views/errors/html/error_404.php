<?php
/**
 * 404 page. Renders the branded layout view (errors/not_found); falls back to a
 * minimal standalone page if the layout cannot be rendered inside the error handler.
 */
try {
    echo view('errors/not_found');

    return;
} catch (\Throwable $e) {
    // fall through to the minimal page below
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page Not Found | Tellglass</title>
    <style>
        body { margin: 0; font-family: Inter, "Helvetica Neue", Helvetica, Arial, sans-serif; background: #f8fafc; color: #475569; }
        .wrap { max-width: 32rem; margin: 6rem auto; padding: 2rem; text-align: center; }
        .code { font-size: 6rem; font-weight: 700; color: #f59e0b; }
        h1 { font-size: 1.875rem; color: #0f172a; margin: 0 0 1rem; }
        a { color: #d97706; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="code">404</div>
        <h1>Page Not Found</h1>
        <p>The page you're looking for doesn't exist or has been moved.</p>
        <p><a href="/">Go Home</a></p>
    </div>
</body>
</html>
