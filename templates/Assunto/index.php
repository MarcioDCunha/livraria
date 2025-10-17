<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Assunto> $assunto
 */
?>
<div class="assunto index content">
    <?= $this->Html->link(__('New Assunto'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Assuntos') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th class="center"><?= $this->Paginator->sort('CodAs') ?></th>
                    <th><?= $this->Paginator->sort('Descricao') ?></th>
                    <th class="actions center"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($assunto as $assunto): ?>
                <tr>
                    <td class="center"><?= $this->Number->format($assunto->CodAs) ?></td>
                    <td><?= h($assunto->Descricao) ?></td>
                    <td class="actions center">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $assunto->CodAs]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $assunto->CodAs]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $assunto->CodAs], ['confirm' => __('Are you sure you want to delete # {0}?', $assunto->CodAs)]) ?>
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
