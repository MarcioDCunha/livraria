<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LivroAssunto $livroAssunto
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Livro Assunto'), ['action' => 'edit', $livroAssunto->Codlas], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Livro Assunto'), ['action' => 'delete', $livroAssunto->Codlas], ['confirm' => __('Are you sure you want to delete # {0}?', $livroAssunto->Codlas), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Livro Assunto'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Livro Assunto'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="livroAssunto view content">
            <h3><?= h($livroAssunto->Codlas) ?></h3>
            <table>
                <tr>
                    <th><?= __('Codlas') ?></th>
                    <td><?= $this->Number->format($livroAssunto->Codlas) ?></td>
                </tr>
                <tr>
                    <th><?= __('Livro Codl') ?></th>
                    <td><?= $this->Number->format($livroAssunto->Livro_Codl) ?></td>
                </tr>
                <tr>
                    <th><?= __('Assunto CodAs') ?></th>
                    <td><?= $this->Number->format($livroAssunto->Assunto_CodAs) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
