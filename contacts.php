<?php
require __DIR__ . '/core/init.php';

$q     = trim($_GET['q'] ?? '');
$page  = max(1, (int)($_GET['page'] ?? 1));
$per   = 10;
$offset = ($page - 1) * $per;
$like  = "%$q%";

if ($q !== '') {
  $stmtCount = $db->prepare(
    'SELECT COUNT(*) FROM contacts
         WHERE name LIKE ? OR email LIKE ? OR phone LIKE ?'
  );
  $stmtCount->execute([$like, $like, $like]);
  $total = (int)$stmtCount->fetchColumn();

  $stmt = $db->prepare(
    'SELECT * FROM contacts
         WHERE name LIKE ? OR email LIKE ? OR phone LIKE ?
         ORDER BY updated_at DESC
         LIMIT ? OFFSET ?'
  );
  $stmt->bindValue(1, $like, PDO::PARAM_STR);
  $stmt->bindValue(2, $like, PDO::PARAM_STR);
  $stmt->bindValue(3, $like, PDO::PARAM_STR);
  $stmt->bindValue(4, $per,  PDO::PARAM_INT);
  $stmt->bindValue(5, $offset, PDO::PARAM_INT);
  $stmt->execute();
} else {
  $total = (int)$db->query('SELECT COUNT(*) FROM contacts')->fetchColumn();

  $stmt = $db->prepare(
    'SELECT * FROM contacts
         ORDER BY updated_at DESC
         LIMIT ? OFFSET ?'
  );
  $stmt->bindValue(1, $per, PDO::PARAM_INT);
  $stmt->bindValue(2, $offset, PDO::PARAM_INT);
  $stmt->execute();
}

$rows  = $stmt->fetchAll();
$pages = max(1, (int)ceil($total / $per));
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Contacts</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/custom.css">
</head>

<body>
  <div class="container">
    <h1>Address Book</h1>

    <form class="controls" method="get" style="margin-bottom:1rem">
    <input class="input search-input" type="text" name="q" placeholder="Search name / email / phone" value="<?= e($q) ?>">
    <button class="btn btn-primary btn-sm" type="submit">Search</button>
      <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/contacts.php">Reset</a> <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/add_contact.php">+ New</a>
    </form>

    <div class="card">
      <table class="table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Updated</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr>
              <td colspan="5">No contacts found.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($rows as $c): ?>
              <tr>
                <td><?= e($c['name']) ?></td>
                <td><?= e($c['email']) ?></td>
                <td><?= e($c['phone']) ?></td>
                <td><?= e($c['updated_at']) ?></td>
                <td>
                  <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/edit_contact.php?id=<?= (int)$c['id'] ?>">Edit</a>
                  <form action="<?= BASE_URL ?>/delete_contact.php" method="post" style="display:inline">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                    <button class="btn btn-danger btn-sm btn-delete" type="submit">Delete</button>
                    </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

      <div class="pagination">
        <?php for ($p = 1; $p <= $pages; $p++): ?>
          <a class="btn" href="?q=<?= urlencode($q) ?>&page=<?= $p ?>" <?= $p === $page ? ' style="font-weight:bold"' : '' ?>><?= $p ?></a>
        <?php endfor; ?>
      </div>
    </div>
  </div>
  <script src="<?= BASE_URL ?>/js/script.js" defer></script>
</body>

</html>