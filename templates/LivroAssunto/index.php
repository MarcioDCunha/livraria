<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\LivroAssunto> $livroAssunto
 */
?>
<div class="livroAssunto index content">
    <?= $this->Html->link(__('New Livro Assunto'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Livro Assunto') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('Codlas') ?></th>
                    <th><?= $this->Paginator->sort('Livro_Codl') ?></th>
                    <th><?= $this->Paginator->sort('Assunto_CodAs') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livroAssunto as $livroAssunto): ?>
                <tr>
                    <td><?= $this->Number->format($livroAssunto->Codlas) ?></td>
                    <td><?= $this->Number->format($livroAssunto->Livro_Codl) ?></td>
                    <td><?= $this->Number->format($livroAssunto->Assunto_CodAs) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $livroAssunto->Codlas]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $livroAssunto->Codlas]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $livroAssunto->Codlas], ['confirm' => __('Are you sure you want to delete # {0}?', $livroAssunto->Codlas)]) ?>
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
