<h1>Liste des labels</h1>

<p>
    <?= $this->Html->link('Ajouter un label', ['action' => 'ajout']) ?>
</p>

<?php if ($labels->isEmpty()): ?>
    <p>Aucun label.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tags</th>
                <th>Created</th>
                <th>Modified</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($labels as $l): ?>
            <tr>
                <td><?= h($l->id) ?></td>
                <td><?= h($l->tags) ?></td>
                <td><?= h($l->created) ?></td>
                <td><?= h($l->modified) ?></td>
                <td>
                    <?= $this->Form->postLink(
                        'Supprimer',
                        ['action' => 'suppression', $l->id],
                        ['confirm' => 'Supprimer ce label ?']
                    ) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
