<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Autor> $autor
 */
?>
<div class="autor index content">
    <?= $this->Html->link(__('New Autor'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Autores') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th class="center"><?= $this->Paginator->sort('CodAu') ?></th>
                    <th><?= $this->Paginator->sort('Nome') ?></th>
                    <th class="actions center"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($autor as $autor): ?>
                <tr>
                    <td class="center"><?= $this->Number->format($autor->CodAu) ?></td>
                    <td><?= h($autor->Nome) ?></td>
                    <td class="actions center">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $autor->CodAu]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $autor->CodAu]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $autor->CodAu], ['confirm' => __('Are you sure you want to delete # {0}?', $autor->CodAu)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
