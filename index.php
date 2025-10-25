<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="logo-cal.png" type="image/x-icon">
</head>
<body>

<div class="calculator">
    <h2>Kalkulator</h2>
    <form method="post">
        <input type="text" name="display" class="display" value="<?php echo htmlspecialchars($_POST['display'] ?? ''); ?>" readonly>

        <div class="row">
            <input type="submit" name="button" value="7">
            <input type="submit" name="button" value="8">
            <input type="submit" name="button" value="9">
            <input type="submit" name="button" value="/" class="operator">
        </div>

        <div class="row">
            <input type="submit" name="button" value="4">
            <input type="submit" name="button" value="5">
            <input type="submit" name="button" value="6">
            <input type="submit" name="button" value="*" class="operator">
        </div>

        <div class="row">
            <input type="submit" name="button" value="1">
            <input type="submit" name="button" value="2">
            <input type="submit" name="button" value="3">
            <input type="submit" name="button" value="-" class="operator">
        </div>

        <div class="row">
            <input type="submit" name="button" value="0">
            <input type="submit" name="button" value="C" class="clear">
            <input type="submit" name="button" value="=" class="equal">
            <input type="submit" name="button" value="+" class="operator">
        </div>
    </form>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $display = $_POST['display'] ?? '';
    $button = $_POST['button'] ?? '';

    if ($button == 'C') {
        $display = '';
    } elseif ($button == '=') {
        try {
            $result = eval("return $display;");
            $display = $result;
        } catch (Throwable $e) {
            $display = 'Error';
        }
    } else {
        $display .= $button;
    }

    // Gunakan JavaScript agar tampilan tidak refresh penuh
    echo "<script>document.querySelector('.display').value = '" . addslashes($display) . "';</script>";
}
?>

</body>
</html>
