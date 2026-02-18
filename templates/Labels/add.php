<h1>Ajout label</h1>

<?= $this->Form->create($label) ?>
    <?= $this->Form->control('tags', ['label' => 'Tags']) ?>
    <?= $this->Form->button('Ajouter') ?>
<?= $this->Form->end() ?>

<p><?= $this->Html->link('Retour', ['action' => 'index']) ?></p>
