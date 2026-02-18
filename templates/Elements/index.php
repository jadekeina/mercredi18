<h1>Liste des elements</h1>


<?php ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Content</th>
                <th>Number</th>
                <th>Created</th>
                <th>Modified</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($elements as $e): ?>
            <tr>
                <td><?= h($e->id) ?></td>
                <td><?= h($e->content) ?></td>
                <td><?= h($e->number) ?></td>
                <td><?= h($e->created) ?></td>
                <td><?= h($e->modified) ?></td>
                <td>
                    <?= $this->Html->link('Profil', ['action' => 'profil', $e->id]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php ?>
