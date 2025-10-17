<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\LivroAutor> $livroAutor
 */
?>
<div class="livroAutor index content">
    <?= $this->Html->link(__('New Livro Autor'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Livro Autor') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('Codlau') ?></th>
                    <th><?= $this->Paginator->sort('Livro_Codl') ?></th>
                    <th><?= $this->Paginator->sort('Autor_CodAu') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livroAutor as $livroAutor): ?>
                <tr>
                    <td><?= $this->Number->format($livroAutor->Codlau) ?></td>
                    <td><?= $livroAutor->Livro_Codl === null ? '' : $this->Number->format($livroAutor->Livro_Codl) ?></td>
                    <td><?= $livroAutor->Autor_CodAu === null ? '' : $this->Number->format($livroAutor->Autor_CodAu) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $livroAutor->Codlau]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $livroAutor->Codlau]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $livroAutor->Codlau], ['confirm' => __('Are you sure you want to delete # {0}?', $livroAutor->Codlau)]) ?>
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
