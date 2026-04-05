<?php
require __DIR__ . '/core/init.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $note = trim($_POST['note'] ?? '');
    if ($name === '') $errors['name'] = 'Name is required';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email';
    if (!$errors) {
        $stmt = $db->prepare('INSERT INTO contacts(name,email,phone,note) VALUES(?,?,?,?)');
        $stmt->execute([$name, $email, $phone, $note]);
        redirect('/contacts.php');
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Add Contact</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/custom.css">
</head>

<body>
    <div class="container">
        <h1>New Contact</h1>
        <div class="card">
            <form method="post">
                <?php csrf_field(); ?>
                <div class="row">
                    <div class="col-6"><label>Name
                            <input name="name" value="<?= e($_POST['name'] ?? '') ?>">
                            <?php if (isset($errors['name'])): ?><small style="color:red;"><?= e($errors['name']) ?></small><?php endif; ?></label></div>
                </div>
                <div class="row">
                    <div class="col-6"><label>Email
                            <input name="email" value="<?= e($_POST['email'] ?? '') ?>">
                            <?php if (isset($errors['email'])): ?><small style="color:red;"><?= e($errors['email']) ?></small><?php endif; ?></label></div>
                </div>
                <div class="row">
                    <div class="col-6"><label>Phone
                            <input name="phone" value="<?= e($_POST['phone'] ?? '') ?>"></label></div>
                </div>
                <div class="row">
                    <div class="col-12"><label>Note
                            <textarea name="note" rows="4"><?= e($_POST['note'] ?? '') ?></textarea></label></div>
                </div>
                <button class="btn" type="submit">Save</button>
                <a class="btn" href="<?= BASE_URL ?>/contacts.php">Cancel</a>
            </form>
        </div>
    </div>
</body>

</html>