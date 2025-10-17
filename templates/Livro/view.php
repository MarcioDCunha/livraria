<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Livro $livro
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Livro'), ['action' => 'edit', $livro->Codl], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Livro'), ['action' => 'delete', $livro->Codl], ['confirm' => __('Are you sure you want to delete # {0}?', $livro->Codl), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Livro'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Livro'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="livro view content">
            <h3><?= h($livro->Titulo) ?></h3>
            <table>
                <tr>
                    <th><?= __('Titulo') ?></th>
                    <td><?= h($livro->Titulo) ?></td>
                </tr>
                <tr>
                    <th><?= __('Editora') ?></th>
                    <td><?= h($livro->Editora) ?></td>
                </tr>
                <tr>
                    <th><?= __('AnoPublicacao') ?></th>
                    <td><?= h($livro->AnoPublicacao) ?></td>
                </tr>
                <tr>
                    <th><?= __('Codl') ?></th>
                    <td><?= $this->Number->format($livro->Codl) ?></td>
                </tr>
                <tr>
                    <th><?= __('Edicao') ?></th>
                    <td><?= $this->Number->format($livro->Edicao) ?></td>
                </tr>
                <tr>
                    <th><?= __('Preco') ?></th>
                    <td><?= $this->Number->format($livro->Preco) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Assunto') ?></h4>
                <?php if (!empty($livro->assunto)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('CodAs') ?></th>
                            <th><?= __('Descricao') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($livro->assunto as $assunto) : ?>
                        <tr>
                            <td><?= h($assunto->CodAs) ?></td>
                            <td><?= h($assunto->Descricao) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Assunto', 'action' => 'view', $assunto->CodAs]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Assunto', 'action' => 'edit', $assunto->CodAs]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Assunto', 'action' => 'delete', $assunto->CodAs], ['confirm' => __('Are you sure you want to delete # {0}?', $assunto->CodAs)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Autor') ?></h4>
                <?php if (!empty($livro->autor)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('CodAu') ?></th>
                            <th><?= __('Nome') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($livro->autor as $autor) : ?>
                        <tr>
                            <td><?= h($autor->CodAu) ?></td>
                            <td><?= h($autor->Nome) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Autor', 'action' => 'view', $autor->CodAu]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Autor', 'action' => 'edit', $autor->CodAu]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Autor', 'action' => 'delete', $autor->CodAu], ['confirm' => __('Are you sure you want to delete # {0}?', $autor->CodAu)]) ?>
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
