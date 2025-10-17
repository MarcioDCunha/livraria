<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * LivroAssunto Controller
 *
 * @property \App\Model\Table\LivroAssuntoTable $LivroAssunto
 * @method \App\Model\Entity\LivroAssunto[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class LivroAssuntoController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $livroAssunto = $this->paginate($this->LivroAssunto);

        $this->set(compact('livroAssunto'));
    }

    /**
     * View method
     *
     * @param string|null $id Livro Assunto id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $livroAssunto = $this->LivroAssunto->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('livroAssunto'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $livroAssunto = $this->LivroAssunto->newEmptyEntity();
        if ($this->request->is('post')) {
            $livroAssunto = $this->LivroAssunto->patchEntity($livroAssunto, $this->request->getData());
            if ($this->LivroAssunto->save($livroAssunto)) {
                $this->Flash->success(__('The livro assunto has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The livro assunto could not be saved. Please, try again.'));
        }
        $this->set(compact('livroAssunto'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Livro Assunto id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $livroAssunto = $this->LivroAssunto->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $livroAssunto = $this->LivroAssunto->patchEntity($livroAssunto, $this->request->getData());
            if ($this->LivroAssunto->save($livroAssunto)) {
                $this->Flash->success(__('The livro assunto has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The livro assunto could not be saved. Please, try again.'));
        }
        $this->set(compact('livroAssunto'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Livro Assunto id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $livroAssunto = $this->LivroAssunto->get($id);
        if ($this->LivroAssunto->delete($livroAssunto)) {
            $this->Flash->success(__('The livro assunto has been deleted.'));
        } else {
            $this->Flash->error(__('The livro assunto could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
