<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Filesystem\Folder;

/**
 * Equipos Controller
 *
 * @property \App\Model\Table\EquiposTable $Equipos
 */
class EquiposController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Equipos->find();
        $equipos = $this->paginate($query);

        $this->set(compact('equipos'));
    }

    /**
     * View method
     *
     * @param string|null $id Equipo id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $equipo = $this->Equipos->get($id, contain: ['Jugadores']);
        $this->set(compact('equipo'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    // src/Controller/EquiposController.php (Método add)

public function add()
{
    $equipo = $this->Equipos->newEmptyEntity();
    if ($this->request->is('post')) {

        // 1. Obtener todos los datos del request
        $data = $this->request->getData();
        $image = $data['logo']; // Obtiene la información del archivo subido

        // Definir la ruta de destino dentro de webroot/img/
        $uploadPath = WWW_ROOT . 'img' . DS . 'logos' . DS;

        // 2. Verificar que se haya subido un archivo sin errores
        if ($image->getError() === 0 && !empty($image->getClientFilename())) {

            // Generar un nombre único para el archivo (usando timestamp para evitar duplicados)
            $fileName = time() . '_' . $image->getClientFilename();

            // Mover el archivo subido del temporal al destino final
            $image->moveTo($uploadPath . $fileName);

            // Guardar la ruta relativa ('logos/nombre_archivo.jpg') en los datos para la base de datos
            $data['logo'] = 'logos/' . $fileName;
        } else {
            // Si no se subió logo, guarda vacío
            $data['logo'] = '';
        }

        // 3. Aplicar los datos (incluyendo la ruta del logo) a la entidad
        $equipo = $this->Equipos->patchEntity($equipo, $data);

        // 4. Guardar la entidad
        if ($this->Equipos->save($equipo)) {
            $this->Flash->success(__('El equipo y su logo han sido guardados.'));
            return $this->redirect(['action' => 'index']);
        }
        $this->Flash->error(__('El equipo no pudo ser guardado. Por favor, inténtelo de nuevo.'));
    }
    $this->set(compact('equipo'));
}

    /**
     * Edit method
     *
     * @param string|null $id Equipo id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $equipo = $this->Equipos->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $equipo = $this->Equipos->patchEntity($equipo, $this->request->getData());
            if ($this->Equipos->save($equipo)) {
                $this->Flash->success(__('The equipo has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The equipo could not be saved. Please, try again.'));
        }
        $this->set(compact('equipo'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Equipo id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $equipo = $this->Equipos->get($id);
        if ($this->Equipos->delete($equipo)) {
            $this->Flash->success(__('The equipo has been deleted.'));
        } else {
            $this->Flash->error(__('The equipo could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
