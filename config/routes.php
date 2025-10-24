<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright       Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link            https://cakephp.org CakePHP(tm) Project
 * @license         https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * This file is loaded in the context of the `Application` class.
 * So you can use `$this` to reference the application class instance
 * if required.
 */
return function (RouteBuilder $routes): void {
    
    // HABILITAR EXTENSIONES: Habilita los sufijos .csv y .pdf en todas las rutas.
    $routes->setExtensions(['json', 'xml', 'csv', 'pdf']);

    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        
        /*
         * RUTA PRINCIPAL (HOME): Ahora apunta a tu nuevo menú de bloques.
         * Visitar / ahora carga JugadoresController::menu.
         */
        $builder->connect('/', ['controller' => 'Jugadores', 'action' => 'menu']);

        /*
         * RUTA ESTÁNDAR DE PAGINAS: Mantenemos la ruta de páginas por si la necesitas.
         */
        $builder->connect('/pages/*', 'Pages::display');

        /*
         * Conecta rutas catchall para todos los controladores.
         * Esta es la línea que hace que /jugadores/index, /jugadores/add, /jugadores/maximosAnotadores, etc., funcionen.
         * NOTA: La línea $builder->fallbacks(DashedRoute::class); estaba duplicada en tu código y fue eliminada.
         */
        $builder->fallbacks(DashedRoute::class);
    });

    /*
     * Si necesitas un conjunto diferente de middleware o ninguno,
     * abre un nuevo scope y define rutas allí.
     */
};