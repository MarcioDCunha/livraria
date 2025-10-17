<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Livro $livro
 * @var \Cake\Collection\CollectionInterface|string[] $assunto
 * @var \Cake\Collection\CollectionInterface|string[] $autor
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Livro'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="livro form content">
            <?= $this->Form->create($livro) ?>
            <fieldset>
                <legend><?= __('Add Livro') ?></legend>
                <?php
                    
                    //echo $this->Form->hidden('Codl', ['value' => $livro_id]);
                    echo $this->Form->control('Titulo');
                    echo $this->Form->control('Editora');
                    echo $this->Form->control('Edicao');
                    echo $this->Form->control('AnoPublicacao');
                    echo $this->Form->control('Preco');
                    echo $this->Form->control('assunto._ids', ['empty' => ['0' => '-- Selecione uma opção --']], ['options' => $assunto]);
                    echo $this->Form->control('autor._ids', ['empty' => ['0' => '-- Selecione uma opção --']], ['options' => $autor]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
