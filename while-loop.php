<table border="1">
    <th>NO</th>
    <th>NAMA</th>
<?php
$aku = 1;

do {
    echo "
    <tr>
        <td>".$aku."</td>
        <td>FINO".$aku."</td>
    <tr>";
        $aku++;
} while ($aku < 10);

?>
</table>