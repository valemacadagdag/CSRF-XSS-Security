<!DOCTYPE html>
<html>
<head>
    <title>Anti-Hacker Lab</title>
    <style>body{font-family:Arial;padding:30px;max-width:500px;margin:auto;}.box{border:1px solid #ccc;padding:20px;border-radius:8px;background:#f9f9f9;}</style>
</head>
<body>
    <div class="box">
        <h2>Secure Form</h2>
        <form method="POST" action="index.php?act=submit">
            <?= csrf_field() ?>
            <label>Input Text / Code:</label><br>
            <input type="text" name="user_input" style="width:100%;padding:8px;margin:8px 0;"><br>
            <button type="submit" style="padding:8px 16px;background:#28a745;color:white;border:none;border-radius:4px;">Submit</button>
        </form>
    </div>
</body>
</html>