<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Application Error</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2rem;
            color: #333;
        }

        h1 {
            color: #c0392b;
        }

        pre {
            background: #f7f7f7;
            padding: 1rem;
            overflow: auto;
        }

        .meta {
            margin: 1rem 0;
            color: #555;
        }

        .stack {
            margin-top: 1rem;
        }
    </style>
</head>

<body>
    <h1>Unhandled Exception</h1>
    <div class="meta">
        <strong>Type:</strong> <?= get_class($exception) ?><br>
        <strong>Message:</strong> <?= esc($exception->getMessage()) ?><br>
        <strong>File:</strong> <?= esc($exception->getFile()) ?>:<?= (int) $exception->getLine() ?><br>
        <strong>Status Code:</strong> <?= (int) $statusCode ?>
    </div>
    <h3>Stack Trace</h3>
    <pre class="stack"><?php foreach ($exception->getTrace() as $i => $trace): ?>
        <?= ($i + 1) . '. ' . (isset($trace['file']) ? $trace['file'] : '[internal]') . ':' . (isset($trace['line']) ? $trace['line'] : '-') . ' - ' . (isset($trace['class']) ? $trace['class'] . $trace['type'] : '') . ($trace['function'] ?? '') ?>
<?php endforeach; ?></pre>
</body>

</html>