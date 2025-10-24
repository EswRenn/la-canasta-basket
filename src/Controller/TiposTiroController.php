<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * TiposTiro Controller
 *
 * @property \App\Model\Table\TiposTiroTable $TiposTiro
 */
class TiposTiroController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->TiposTiro->find();
        $tiposTiro = $this->paginate($query);

        $this->set(compact('tiposTiro'));
    }

    /**
     * View method
     *
     * @param string|null $id Tipos Tiro id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $tiposTiro = $this->TiposTiro->get($id, contain: []);
        $this->set(compact('tiposTiro'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $tiposTiro = $this->TiposTiro->newEmptyEntity();
        if ($this->request->is('post')) {
            $tiposTiro = $this->TiposTiro->patchEntity($tiposTiro, $this->request->getData());
            if ($this->TiposTiro->save($tiposTiro)) {
                $this->Flash->success(__('The tipos tiro has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The tipos tiro could not be saved. Please, try again.'));
        }
        $this->set(compact('tiposTiro'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Tipos Tiro id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $tiposTiro = $this->TiposTiro->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $tiposTiro = $this->TiposTiro->patchEntity($tiposTiro, $this->request->getData());
            if ($this->TiposTiro->save($tiposTiro)) {
                $this->Flash->success(__('The tipos tiro has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The tipos tiro could not be saved. Please, try again.'));
        }
        $this->set(compact('tiposTiro'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Tipos Tiro id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $tiposTiro = $this->TiposTiro->get($id);
        if ($this->TiposTiro->delete($tiposTiro)) {
            $this->Flash->success(__('The tipos tiro has been deleted.'));
        } else {
            $this->Flash->error(__('The tipos tiro could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
