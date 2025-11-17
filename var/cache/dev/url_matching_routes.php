<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/xdebug' => [[['_route' => '_profiler_xdebug', '_controller' => 'web_profiler.controller.profiler::xdebugAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
        '/animal' => [[['_route' => 'app_animal_index', '_controller' => 'App\\Controller\\AnimalController::index'], null, ['GET' => 0], null, true, false, null]],
        '/animal/new' => [[['_route' => 'app_animal_new', '_controller' => 'App\\Controller\\AnimalController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/enclos' => [[['_route' => 'app_enclos_index', '_controller' => 'App\\Controller\\EnclosController::index'], null, ['GET' => 0], null, false, false, null]],
        '/enclos/new' => [[['_route' => 'app_enclos_new', '_controller' => 'App\\Controller\\EnclosController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/espace' => [[['_route' => 'app_espace_index', '_controller' => 'App\\Controller\\EspaceController::index'], null, ['GET' => 0], null, false, false, null]],
        '/espace/new' => [[['_route' => 'app_espace_new', '_controller' => 'App\\Controller\\EspaceController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:38)'
                    .'|wdt/([^/]++)(*:57)'
                    .'|profiler/(?'
                        .'|font/([^/\\.]++)\\.woff2(*:98)'
                        .'|([^/]++)(?'
                            .'|/(?'
                                .'|search/results(*:134)'
                                .'|router(*:148)'
                                .'|exception(?'
                                    .'|(*:168)'
                                    .'|\\.css(*:181)'
                                .')'
                            .')'
                            .'|(*:191)'
                        .')'
                    .')'
                .')'
                .'|/animal/([^/]++)(?'
                    .'|(*:221)'
                    .'|/(?'
                        .'|edit(*:237)'
                        .'|delete(*:251)'
                    .')'
                .')'
                .'|/e(?'
                    .'|nclos/([^/]++)(?'
                        .'|(*:283)'
                        .'|/edit(*:296)'
                        .'|(*:304)'
                    .')'
                    .'|space/([^/]++)(?'
                        .'|(*:330)'
                        .'|/edit(*:343)'
                        .'|(*:351)'
                    .')'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        38 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        57 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        98 => [[['_route' => '_profiler_font', '_controller' => 'web_profiler.controller.profiler::fontAction'], ['fontName'], null, null, false, false, null]],
        134 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        148 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        168 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        181 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        191 => [[['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null]],
        221 => [[['_route' => 'app_animal_show', '_controller' => 'App\\Controller\\AnimalController::show'], ['idAnimal'], ['GET' => 0], null, false, true, null]],
        237 => [[['_route' => 'app_animal_edit', '_controller' => 'App\\Controller\\AnimalController::edit'], ['idAnimal'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        251 => [[['_route' => 'app_animal_delete', '_controller' => 'App\\Controller\\AnimalController::delete'], ['idAnimal'], ['POST' => 0], null, false, false, null]],
        283 => [[['_route' => 'app_enclos_show', '_controller' => 'App\\Controller\\EnclosController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        296 => [[['_route' => 'app_enclos_edit', '_controller' => 'App\\Controller\\EnclosController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        304 => [[['_route' => 'app_enclos_delete', '_controller' => 'App\\Controller\\EnclosController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        330 => [[['_route' => 'app_espace_show', '_controller' => 'App\\Controller\\EspaceController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        343 => [[['_route' => 'app_espace_edit', '_controller' => 'App\\Controller\\EspaceController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        351 => [
            [['_route' => 'app_espace_delete', '_controller' => 'App\\Controller\\EspaceController::delete'], ['id'], ['POST' => 0], null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
