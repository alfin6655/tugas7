<table border="1">
    <th>NO</th>
    <th>NAMA</th>
<?php
$i = 0;

do {
    echo "
    <tr>
        <td>".$i."</td>
        <td>ALPINO".$i."</td>
    <tr>";
        $i++;
} while ($i < 10);

?>
</table>