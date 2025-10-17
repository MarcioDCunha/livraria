<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Assunto Controller
 *
 * @property \App\Model\Table\AssuntoTable $Assunto
 * @method \App\Model\Entity\Assunto[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class AssuntoController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $assunto = $this->paginate($this->Assunto);

        $this->set(compact('assunto'));
    }

    /**
     * View method
     *
     * @param string|null $id Assunto id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $assunto = $this->Assunto->get($id, [
            'contain' => ['Livro'],
        ]);

        $this->set(compact('assunto'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $assunto = $this->Assunto->newEmptyEntity();
        if ($this->request->is('post')) {
            $assunto = $this->Assunto->patchEntity($assunto, $this->request->getData());
            if ($this->Assunto->save($assunto)) {
                $this->Flash->success(__('The assunto has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The assunto could not be saved. Please, try again.'));
        }
        $livro = $this->Assunto->Livro->find('list', ['limit' => 200])->all();
        $this->set(compact('assunto', 'livro'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Assunto id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $assunto = $this->Assunto->get($id, [
            'contain' => ['Livro'],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $assunto = $this->Assunto->patchEntity($assunto, $this->request->getData());
            if ($this->Assunto->save($assunto)) {
                $this->Flash->success(__('The assunto has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The assunto could not be saved. Please, try again.'));
        }
        $livro = $this->Assunto->Livro->find('list', ['limit' => 200])->all();
        $this->set(compact('assunto', 'livro'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Assunto id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $assunto = $this->Assunto->get($id);
        if ($this->Assunto->delete($assunto)) {
            $this->Flash->success(__('The assunto has been deleted.'));
        } else {
            $this->Flash->error(__('The assunto could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
