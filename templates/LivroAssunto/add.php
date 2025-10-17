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
            <?= $this->Html->link(__('List Livro Assunto'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="livroAssunto form content">
            <?= $this->Form->create($livroAssunto) ?>
            <fieldset>
                <legend><?= __('Add Livro Assunto') ?></legend>
                <?php
                    echo $this->Form->control('Livro_Codl');
                    echo $this->Form->control('Assunto_CodAs');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
