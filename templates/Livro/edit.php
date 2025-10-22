<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Livro $livro
 * @var string[]|\Cake\Collection\CollectionInterface $assunto
 * @var string[]|\Cake\Collection\CollectionInterface $autor
 */



?>
<script>
$(document).ready(function(){
   $('.money').mask('000.000.000,00', {reverse: true});
  
  $(".money").change(function(){
    $("#value").html($(this).val().replace('.',''));
  })
});
</script>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $livro->Codl],
                ['confirm' => __('Are you sure you want to delete # {0}?', $livro->Codl), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Livro'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="livro form content">
            <?= $this->Form->create($livro) ?>
            <fieldset>
                <legend><?= __('Edit Livro') ?></legend>
                <?php
                    echo $this->Form->control('Titulo');
                    echo $this->Form->control('Editora');
                    echo $this->Form->control('Edicao');
                    echo $this->Form->control('AnoPublicacao');
                    //echo $this->Form->control('Preco', ['class' => 'mask-money','label' => 'Preço']);
                    echo $this->Form->control('Preco', ['class' => 'money','label' => 'Preço','type' => 'text']);
                    echo $this->Form->control('assunto._ids', ['empty' => ['0' => '-- Selecione uma opção --']], ['options' => $assunto]);
                    echo $this->Form->control('autor._ids', ['empty' => ['0' => '-- Selecione uma ou mais opções --']], ['options' => $autor]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
