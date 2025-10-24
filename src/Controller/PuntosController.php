<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Puntos Controller
 *
 * @property \App\Model\Table\PuntosTable $Puntos
 */
class PuntosController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Puntos->find()
            ->contain(['Jugadors', 'Jornadas', 'TipoTiros']);
        $puntos = $this->paginate($query);

        $this->set(compact('puntos'));
    }

    /**
     * View method
     *
     * @param string|null $id Punto id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $punto = $this->Puntos->get($id, contain: ['Jugadors', 'Jornadas', 'TipoTiros']);
        $this->set(compact('punto'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $punto = $this->Puntos->newEmptyEntity();
        if ($this->request->is('post')) {
            $punto = $this->Puntos->patchEntity($punto, $this->request->getData());
            if ($this->Puntos->save($punto)) {
                $this->Flash->success(__('The punto has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The punto could not be saved. Please, try again.'));
        }
        $jugadors = $this->Puntos->Jugadors->find('list', limit: 200)->all();
        $jornadas = $this->Puntos->Jornadas->find('list', limit: 200)->all();
        $tipoTiros = $this->Puntos->TipoTiros->find('list', limit: 200)->all();
        $this->set(compact('punto', 'jugadors', 'jornadas', 'tipoTiros'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Punto id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $punto = $this->Puntos->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $punto = $this->Puntos->patchEntity($punto, $this->request->getData());
            if ($this->Puntos->save($punto)) {
                $this->Flash->success(__('The punto has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The punto could not be saved. Please, try again.'));
        }
        $jugadors = $this->Puntos->Jugadors->find('list', limit: 200)->all();
        $jornadas = $this->Puntos->Jornadas->find('list', limit: 200)->all();
        $tipoTiros = $this->Puntos->TipoTiros->find('list', limit: 200)->all();
        $this->set(compact('punto', 'jugadors', 'jornadas', 'tipoTiros'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Punto id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $punto = $this->Puntos->get($id);
        if ($this->Puntos->delete($punto)) {
            $this->Flash->success(__('The punto has been deleted.'));
        } else {
            $this->Flash->error(__('The punto could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
