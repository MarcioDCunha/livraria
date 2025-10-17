<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Livro Controller
 *
 * @property \App\Model\Table\LivroTable $Livro
 * @method \App\Model\Entity\Livro[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class LivroController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $livro = $this->paginate($this->Livro);

        $this->set(compact('livro'));
    }

    /**
     * View method
     *
     * @param string|null $id Livro id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $livro = $this->Livro->get($id, [
            'contain' => ['Assunto', 'Autor'],
        ]);

        $this->set(compact('livro'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $livro = $this->Livro->newEmptyEntity();
        $livro_ar =  $this->Livro->find()->order(['Codl' => 'DESC'])->first();
        $livro_id = ($livro_ar->Codl) + 1;

        if ($this->request->is('post')) {
            $livro = $this->Livro->patchEntity($livro, $this->request->getData());
            $livro->Codl = $livro_id;
            //debug($livro);
            //debug($livro->Codl);
            //stop;
            if ($this->Livro->save($livro)) {    // , ['livro_id' => $livro->Codl]
                $this->Flash->success(__('The livro has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The livro could not be saved. Please, try again.'));
        }
        $assunto = $this->Livro->Assunto->find('list', ['limit' => 200])->all();
        $autor = $this->Livro->Autor->find('list', ['limit' => 200])->all();
        $this->set(compact('livro', 'assunto', 'autor'));  //, 'livro_id'
    }

    /**
     * Edit method
     *
     * @param string|null $id Livro id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $livro = $this->Livro->get($id, [
            'contain' => ['Assunto', 'Autor'],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $livro = $this->Livro->patchEntity($livro, $this->request->getData());
            if ($this->Livro->save($livro)) {
                $this->Flash->success(__('The livro has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The livro could not be saved. Please, try again.'));
        }
        $assunto = $this->Livro->Assunto->find('list', ['limit' => 200])->all();
        $autor = $this->Livro->Autor->find('list', ['limit' => 200])->all();
        $this->set(compact('livro', 'assunto', 'autor'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Livro id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $livro = $this->Livro->get($id);
        if ($this->Livro->delete($livro)) {
            $this->Flash->success(__('The livro has been deleted.'));
        } else {
            $this->Flash->error(__('The livro could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
