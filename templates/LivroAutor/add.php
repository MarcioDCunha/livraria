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
            <?= $this->Html->link(__('List Livro Autor'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="livroAutor form content">
            <?= $this->Form->create($livroAutor) ?>
            <fieldset>
                <legend><?= __('Add Livro Autor') ?></legend>
                <?php
                    echo $this->Form->control('Livro_Codl');
                    echo $this->Form->control('Autor_CodAu');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
