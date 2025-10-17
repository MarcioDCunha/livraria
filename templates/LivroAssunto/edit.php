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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $livroAssunto->Codlas],
                ['confirm' => __('Are you sure you want to delete # {0}?', $livroAssunto->Codlas), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Livro Assunto'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="livroAssunto form content">
            <?= $this->Form->create($livroAssunto) ?>
            <fieldset>
                <legend><?= __('Edit Livro Assunto') ?></legend>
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
