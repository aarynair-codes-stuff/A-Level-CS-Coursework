<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'includes/dbh.inc.php';
require_once 'includes/skills_view.inc.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>

<?php
output_skills($pdo, 'leadership');
?>

</body>
</html>
