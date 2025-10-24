<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\ORM\Query; 
use Cake\ORM\TableRegistry; 
use Cake\View\View;
use Dompdf\Dompdf; 
use App\Model\Table\PuntosTable; 
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Core\Configure;
use Cake\Filesystem\Folder;
use Cake\Filesystem\File;

/**
 * Jugadores Controller
 *
 * @property \App\Model\Table\JugadoresTable $Jugadores
 * @property \App\Model\Table\PuntosTable $Puntos
 */
class JugadoresController extends AppController
{
    // --- CRUD ESTÁNDAR ---

    public function index()
    {
        $query = $this->Jugadores->find()
            ->contain(['Equipos']);
        $jugadores = $this->paginate($query);

        $this->set(compact('jugadores'));
    }

    public function view($id = null)
    {
        $jugadore = $this->Jugadores->get($id, contain: ['Equipos']);
        $this->set(compact('jugadore'));
    }

    // --- LÓGICA DE SUBIDA DE FOTOS EN ADD ---
    public function add()
    {
        $jugador = $this->Jugadores->newEmptyEntity();
        if ($this->request->is('post')) {
            
            $data = $this->request->getData();
            $image = $data['foto']; 
            
            $uploadPath = WWW_ROOT . 'img' . DS . 'jugadores' . DS; 
            
            // Lógica de Subida de Archivo
            if ($image->getError() === 0 && !empty($image->getClientFilename())) {
                
                $fileName = time() . '_' . $image->getClientFilename();
                $image->moveTo($uploadPath . $fileName);
                
                $data['foto'] = 'jugadores/' . $fileName; 
            } else {
                $data['foto'] = '';
            }

            $jugador = $this->Jugadores->patchEntity($jugador, $data);

            if ($this->Jugadores->save($jugador)) {
                $this->Flash->success(__('El jugador ha sido guardado.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el jugador. Por favor, inténtelo de nuevo.'));
        }
        
        $equipos = $this->Jugadores->Equipos->find('list', ['limit' => 200])->all();
        $this->set(compact('jugador', 'equipos'));
    } 


    // --- LÓGICA DE SUBIDA DE FOTOS EN EDIT ---
    public function edit($id = null)
    {
        $jugador = $this->Jugadores->get($id, contain: []); 
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            
            $data = $this->request->getData();
            $image = $data['foto'];
            $uploadPath = WWW_ROOT . 'img' . DS . 'jugadores' . DS;
            
            // Lógica de Subida de Archivo: Si se ha subido un nuevo archivo
            if ($image->getError() === 0 && !empty($image->getClientFilename())) {
                
                // Opcional: Eliminar la foto anterior (si existe)
                if (!empty($jugador->foto)) {
                    @unlink(WWW_ROOT . 'img' . DS . $jugador->foto);
                }
                
                $fileName = time() . '_' . $image->getClientFilename();
                $image->moveTo($uploadPath . $fileName);
                $data['foto'] = 'jugadores/' . $fileName; // Ruta a guardar en DB
            } else {
                // Si no se subió una nueva foto, mantiene la existente
                unset($data['foto']);
            }

            $jugador = $this->Jugadores->patchEntity($jugador, $data);
            
            if ($this->Jugadores->save($jugador)) {
                $this->Flash->success(__('El jugador ha sido actualizado.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('El jugador no pudo ser guardado. Por favor, inténtelo de nuevo.'));
        }
        
        $equipos = $this->Jugadores->Equipos->find('list', limit: 200)->all();
        $this->set(compact('jugador', 'equipos'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $jugadore = $this->Jugadores->get($id);
        
        if ($this->Jugadores->delete($jugadore)) {
             if (!empty($jugadore->foto)) {
                @unlink(WWW_ROOT . 'img' . DS . $jugadore->foto);
            }
            $this->Flash->success(__('El jugador ha sido eliminado.'));
        } else {
            $this->Flash->error(__('El jugador no pudo ser eliminado. Por favor, inténtelo de nuevo.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    // --- MÉTODOS DE REPORTES ---

    public function maximosAnotadores()
    {
        // 1. EJECUCIÓN DE LA CONSULTA (DEBE IR PRIMERO)
        $puntosTable = TableRegistry::getTableLocator()->get('Puntos');

        $query = $this->Jugadores->find();
        
        $query
            ->select([
                'id' => 'Jugadores.id',
                'nombre_equipo' => 'Equipos.nombre', 
                'nombre_completo' => $query->func()->concat([
                    'Jugadores.nombre' => 'identifier', 
                    ' ',                             
                    'Jugadores.apellido' => 'identifier' 
                ]),
                'total_puntos' => $query->func()->sum('Puntos.cantidad_puntos') 
            ])
            ->innerJoin(
                ['Puntos' => 'puntos'],
                ['Puntos.jugador_id = Jugadores.id']
            )
            ->innerJoin(
                ['Equipos' => 'equipos'],
                ['Equipos.id = Jugadores.equipo_id']
            )
            ->group(['Jugadores.id'])
            ->order(['total_puntos' => 'DESC']);

        $anotadores = $query->all(); // <-- Los datos están listos aquí
        $title = 'Máximos Anotadores del Torneo';

        // Establecer variables para la vista HTML estándar (si el usuario navega a /jugadores/maximos-anotadores)
        $this->set(compact('anotadores', 'title')); 


        // 2. LÓGICA DE EXPORTACIÓN CSV (GENERACIÓN DIRECTA Y ROBUSTA - NO USA PLANTILLA)
        if ($this->request->getParam('_ext') === 'csv') {
            
            $output = '';
            $headers = ['Posicion', 'Nombre Completo', 'Equipo', 'Total Puntos'];
            $output .= implode(';', $headers) . "\n"; 

            $posicion = 1;
            foreach ($anotadores as $anotador) {
                $row = [
                    $posicion++,
                    $anotador->nombre_completo,
                    $anotador->nombre_equipo,
                    $anotador->total_puntos
                ];
                $output .= implode(';', $row) . "\n";
            }

            $this->response = $this->response->withType('csv');
            $this->response = $this->response->withDownload('Maximos_Anotadores_' . date('Ymd') . '.csv');
            $this->response = $this->response->withStringBody($output);
            
            return $this->response;
        }


        // 3. LÓGICA DE EXPORTACIÓN PDF (GENERACIÓN DIRECTA DE HTML EN EL CONTROLADOR)
        if ($this->request->getParam('_ext') === 'pdf') {
            
            // 3a. Construir el HTML necesario para Dompdf con los datos
            $html = '<!DOCTYPE html><html><head>
                        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
                        <style>
                            body { font-family: sans-serif; }
                            h1 { color: #333; }
                            table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                            th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
                            th { background-color: #f2f2f2; }
                        </style>
                    </head><body>';

            $html .= '<h1>' . h($title) . '</h1>';
            $html .= '<table><thead><tr>
                        <th>Posición</th><th>Nombre Completo</th><th>Equipo</th><th>Total Puntos</th>
                    </tr></thead><tbody>';

            $posicion = 1;
            foreach ($anotadores as $anotador) {
                // Usamos h() para escapar los datos y prevenir problemas con caracteres especiales en HTML
                $html .= '<tr>
                    <td>' . $posicion++ . '</td>
                    <td>' . h($anotador->nombre_completo) . '</td>
                    <td>' . h($anotador->nombre_equipo) . '</td>
                    <td>' . $anotador->total_puntos . '</td>
                </tr>';
            }
            $html .= '</tbody></table></body></html>';

            // 3b. Procesar con Dompdf
            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            // 3c. Enviar la respuesta
            $this->response = $this->response->withType('application/pdf');
            $this->response = $this->response->withDownload('Maximos_Anotadores_' . date('Ymd') . '.pdf');
            $this->response = $this->response->withStringBody($dompdf->output());
            
            return $this->response;
        }
    }

    public function menu()
{
    // Establece un título para la vista
    $this->set('title', 'Menú Principal de Bloques'); 
    
    // Esta acción simplemente renderiza la plantilla templates/Jugadores/menu.php
}


    public function listaGeneral()
    {
        $jugadores = $this->Jugadores->find()
            ->contain(['Equipos']) 
            ->order(['Equipos.nombre' => 'ASC', 'Jugadores.apellido' => 'ASC'])
            ->all();

        $jugadoresAgrupados = $jugadores->groupBy('equipo.nombre');

        $this->set(compact('jugadoresAgrupados'));
        $this->set('title', 'Lista General de Jugadores (Agrupados por Equipo)');
    }

    public function listaPorEquipo($equipoId = null)
    {
        if (!$equipoId) {
            $this->Flash->error(__('Debe proporcionar un ID de equipo.'));
            return $this->redirect(['controller' => 'Equipos', 'action' => 'index']);
        }
        
        try {
            $equipo = $this->Jugadores->Equipos->get($equipoId);

            $jugadores = $this->Jugadores->find()
                ->where(['Jugadores.equipo_id' => $equipoId])
                ->order(['Jugadores.apellido' => 'ASC'])
                ->all();

        } catch (RecordNotFoundException $e) {
            $this->Flash->error(__('El equipo especificado no existe.'));
            return $this->redirect(['controller' => 'Equipos', 'action' => 'index']);
        }

        $this->set(compact('equipo', 'jugadores'));
        $this->set('title', 'Jugadores del Equipo: ' . $equipo->nombre);
    }
}