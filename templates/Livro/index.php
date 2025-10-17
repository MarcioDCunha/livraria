<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Livro> $livro
 */
?>
<div class="livro index content">
    <?= $this->Html->link(__('New Livro'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Livros') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th class="center"><?= $this->Paginator->sort('Codl') ?></th>
                    <th><?= $this->Paginator->sort('Titulo') ?></th>
                    <th><?= $this->Paginator->sort('Editora') ?></th>
                    <th class="center"><?= $this->Paginator->sort('Edicao') ?></th>
                    <th class="center"><?= $this->Paginator->sort('AnoPublicacao') ?></th>
                    <th><?= $this->Paginator->sort('Preco') ?></th>
                    <th class="actions center"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livro as $livro): ?>
                <tr>
                    <td class="center"><?= $this->Number->format($livro->Codl) ?></td>
                    <td><?= h($livro->Titulo) ?></td>
                    <td><?= h($livro->Editora) ?></td>
                    <td class="center"><?= $this->Number->format($livro->Edicao) ?>ª</td>
                    <td class="center"><?= h($livro->AnoPublicacao) ?></td>
                    <td>R$ <?= $this->Number->format($livro->Preco) ?></td>
                    <td class="actions center">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $livro->Codl]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $livro->Codl]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $livro->Codl], ['confirm' => __('Are you sure you want to delete # {0}?', $livro->Codl)]) ?>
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
