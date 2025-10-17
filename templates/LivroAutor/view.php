<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LivroAutor $livroAutor
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Livro Autor'), ['action' => 'edit', $livroAutor->Codlau], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Livro Autor'), ['action' => 'delete', $livroAutor->Codlau], ['confirm' => __('Are you sure you want to delete # {0}?', $livroAutor->Codlau), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Livro Autor'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Livro Autor'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="livroAutor view content">
            <h3><?= h($livroAutor->Codlau) ?></h3>
            <table>
                <tr>
                    <th><?= __('Codlau') ?></th>
                    <td><?= $this->Number->format($livroAutor->Codlau) ?></td>
                </tr>
                <tr>
                    <th><?= __('Livro Codl') ?></th>
                    <td><?= $livroAutor->Livro_Codl === null ? '' : $this->Number->format($livroAutor->Livro_Codl) ?></td>
                </tr>
                <tr>
                    <th><?= __('Autor CodAu') ?></th>
                    <td><?= $livroAutor->Autor_CodAu === null ? '' : $this->Number->format($livroAutor->Autor_CodAu) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
