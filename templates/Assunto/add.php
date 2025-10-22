<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Assunto $assunto
 * @var \Cake\Collection\CollectionInterface|string[] $livro
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Assunto'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="assunto form content">
            <?= $this->Form->create($assunto) ?>
            <fieldset>
                <legend><?= __('Add Assunto') ?></legend>
                <?php
                    echo $this->Form->control('Descricao');
                    echo $this->Form->control('livro._ids', ['empty' => ['0' => '-- Selecione uma ou mais opções --']], ['options' => $livro]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
