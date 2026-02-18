<h1>Profil element</h1>

<ul>
    <li><strong>ID :</strong> <?= h($element->id) ?></li>
    <li><strong>Content :</strong> <?= h($element->content) ?></li>
    <li><strong>Number :</strong> <?= h($element->number) ?></li>
    <li><strong>Created :</strong> <?= h($element->created) ?></li>
    <li><strong>Modified :</strong> <?= h($element->modified) ?></li>
</ul>

<p><?= $this->Html->link('Retour', ['action' => 'index']) ?></p>
