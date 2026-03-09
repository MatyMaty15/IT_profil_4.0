<?php
$message = "";
$messageType = "";

// Načtení dat z profile.json
$profileFile = 'profile.json';
$profileData = [];
if (file_exists($profileFile)) {
    $jsonContent = file_get_contents($profileFile);
    $profileData = json_decode($jsonContent, true);
    if (!isset($profileData['interests'])) {
        $profileData['interests'] = [];
    }
} else {
    $profileData['interests'] = [];
}

// Zpracování POST požadavku
if (isset($_POST['new_interest'])) {
    $newInterest = trim($_POST['new_interest']);
    if (empty($newInterest)) {
        $message = "Pole nesmí být prázdné.";
        $messageType = "error";
    } else {
        // Kontrola duplicit bez ohledu na velikost písmen
        $exists = false;
        foreach ($profileData['interests'] as $interest) {
            if (strtolower($interest) === strtolower($newInterest)) {
                $exists = true;
                break;
            }
        }
        if ($exists) {
            $message = "Tento zájem už existuje.";
            $messageType = "error";
        } else {
            $profileData['interests'][] = $newInterest;
            file_put_contents($profileFile, json_encode($profileData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $message = "Zájem byl úspěšně přidán.";
            $messageType = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>IT Profil 4.0</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>IT Profil 4.0</h1>

    <?php if (!empty($message)): ?>
        <p class="<?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="new_interest" required placeholder="Zadejte nový zájem">
        <button type="submit">Přidat zájem</button>
    </form>

    <h2>Moje zájmy</h2>
    <ul>
        <?php foreach ($profileData['interests'] as $interest): ?>
            <li><?php echo htmlspecialchars($interest); ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
