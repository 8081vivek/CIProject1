<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Dashboard</h1>
    <h1>Welcome, <?php echo $user['name']; ?>!</h1>
    <p>Email: <?php echo $user['email']; ?></p>
    <p>Welcome to your dashboard!</p>
    <a href="/logout">Logout</a>

</body>
</html>