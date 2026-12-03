<?php

return [
    // Tasa de impuesto aplicada en la facturación (0.18 = 18 %).
    'iva' => 0.18,

    // Serie del número de factura: F001-000001, F001-000002, ...
    'serie' => 'F001',

    // Datos del sistema (se muestran en "Acerca de" y en el pie de página)
    'nombre_negocio' => 'Botica',
    'nombre_sistema' => 'Sistema de Facturación y Control de Inventarios',
    'institucion'    => 'IESTP “Pedro P. Díaz”',
    'carrera'        => 'Desarrollo de Sistemas de Información',
    'modulo'         => 'Programación de Sistemas de Información',
    'unidad'         => 'Desarrollo Web Integrado',

    // Autores del proyecto (edite nombres y cargos aquí)
    'autores' => [
        [
            'nombre'    => 'Alarcón Correa Adrian Gustavo',
            'cargo'     => 'Líder del proyecto y desarrollador de base de datos',
            'funciones' => 'Diseño y creación de la base de datos (migraciones, modelos y datos de prueba) y módulo de facturación.',
        ],
        [
            'nombre'    => 'Ticona Coaquira Deivys Ludwing',
            'cargo'     => 'Desarrollador de interfaz y seguridad',
            'funciones' => 'Diseño general de la interfaz, autenticación de usuarios y módulos de clientes y proveedores.',
        ],
        [
            'nombre'    => 'Quispe Silvana Andree',
            'cargo'     => 'Desarrollador de inventario y reportes',
            'funciones' => 'Módulos de artículos y control de stock, devoluciones y consultas.',
        ],
    ],
];
