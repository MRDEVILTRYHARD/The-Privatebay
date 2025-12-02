<?php
require 'vendor/autoload.php';
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$appName = $_ENV['APP_NAME'] ?? getenv('APP_NAME') ?? 'DefaultAppName';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>404 - Page Not Found</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #1e1e1e; /* dark grey */
      color: #ff6f00; /* orange */
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
    }

    .container {
      max-width: 500px;
    }

    h1 {
      font-size: 8rem;
      margin: 0;
      line-height: 1;
    }

    p {
      font-size: 1.5rem;
      margin-top: 1rem;
      margin-bottom: 2rem;
    }

    a {
      text-decoration: none;
      color: #1e1e1e;
      background-color: #ff6f00;
      padding: 0.75rem 1.5rem;
      border-radius: 5px;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    a:hover {
      background-color: #ffa040;
    }

    @media (max-width: 600px) {
      h1 {
        font-size: 5rem;
      }

      p {
        font-size: 1.2rem;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>404</h1>
    <p>Welcome to the void..</p>
    <a href="/">Return to <?php echo $appName; ?></a>
  </div>
</body>
</html>
