<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * LivroAutor Controller
 *
 * @property \App\Model\Table\LivroAutorTable $LivroAutor
 * @method \App\Model\Entity\LivroAutor[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class LivroAutorController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $livroAutor = $this->paginate($this->LivroAutor);

        $this->set(compact('livroAutor'));
    }

    /**
     * View method
     *
     * @param string|null $id Livro Autor id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $livroAutor = $this->LivroAutor->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('livroAutor'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $livroAutor = $this->LivroAutor->newEmptyEntity();
        if ($this->request->is('post')) {
            $livroAutor = $this->LivroAutor->patchEntity($livroAutor, $this->request->getData());
            if ($this->LivroAutor->save($livroAutor)) {
                $this->Flash->success(__('The livro autor has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The livro autor could not be saved. Please, try again.'));
        }
        $this->set(compact('livroAutor'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Livro Autor id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $livroAutor = $this->LivroAutor->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $livroAutor = $this->LivroAutor->patchEntity($livroAutor, $this->request->getData());
            if ($this->LivroAutor->save($livroAutor)) {
                $this->Flash->success(__('The livro autor has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The livro autor could not be saved. Please, try again.'));
        }
        $this->set(compact('livroAutor'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Livro Autor id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $livroAutor = $this->LivroAutor->get($id);
        if ($this->LivroAutor->delete($livroAutor)) {
            $this->Flash->success(__('The livro autor has been deleted.'));
        } else {
            $this->Flash->error(__('The livro autor could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
