<!DOCTYPE html>
<html>
<head>
    <title>Result Page</title>
    <style>body{font-family:Arial;padding:30px;max-width:500px;margin:auto;}.box{border:1px solid #ccc;padding:20px;border-radius:8px;background:#f9f9f9;}</style>
</head>
<body>
    <div class="box">
        <h2>Output Result</h2>
        <p><strong>Your input:</strong></p>
        <div style="background:#eee;padding:12px;border-radius:4px;">
            <?= htmlspecialchars($user_input, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <br>
        <a href="index.php?act=form"> Back to Form</a>
    </div>
</body>
</html>