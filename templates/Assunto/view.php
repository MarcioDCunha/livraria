<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Assunto $assunto
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Assunto'), ['action' => 'edit', $assunto->CodAs], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Assunto'), ['action' => 'delete', $assunto->CodAs], ['confirm' => __('Are you sure you want to delete # {0}?', $assunto->CodAs), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Assunto'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Assunto'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="assunto view content">
            <h3><?= h($assunto->Descricao) ?></h3>
            <table>
                <tr>
                    <th><?= __('Descricao') ?></th>
                    <td><?= h($assunto->Descricao) ?></td>
                </tr>
                <tr>
                    <th><?= __('CodAs') ?></th>
                    <td><?= $this->Number->format($assunto->CodAs) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Livro') ?></h4>
                <?php if (!empty($assunto->livro)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Codl') ?></th>
                            <th><?= __('Titulo') ?></th>
                            <th><?= __('Editora') ?></th>
                            <th><?= __('Edicao') ?></th>
                            <th><?= __('AnoPublicacao') ?></th>
                            <th><?= __('Preco') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($assunto->livro as $livro) : ?>
                        <tr>
                            <td><?= h($livro->Codl) ?></td>
                            <td><?= h($livro->Titulo) ?></td>
                            <td><?= h($livro->Editora) ?></td>
                            <td><?= h($livro->Edicao) ?></td>
                            <td><?= h($livro->AnoPublicacao) ?></td>
                            <td><?= h($livro->Preco) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Livro', 'action' => 'view', $livro->Codl]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Livro', 'action' => 'edit', $livro->Codl]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Livro', 'action' => 'delete', $livro->Codl], ['confirm' => __('Are you sure you want to delete # {0}?', $livro->Codl)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
