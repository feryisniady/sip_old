
    <table border="1">
        <thead>
            <tr>
                <th>ID_ST</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $d) : ?>
            <tr>
                <td><?= $d['id_st'];?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        
    </table>

