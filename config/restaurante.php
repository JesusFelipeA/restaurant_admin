<?php

/*
|--------------------------------------------------------------------------
| Datos del restaurante para los tickets
|--------------------------------------------------------------------------
|
| Se pueden cambiar desde el archivo .env sin tocar el código, por ejemplo:
|
|   TICKET_DIRECCION="Av. Principal 123, Col. Centro"
|   TICKET_TELEFONO="55 1234 5678"
|   TICKET_RFC="XAXX010101000"
|   TICKET_ANCHO=80
|
*/

return [

    'nombre' => env('TICKET_NOMBRE', 'BARBACOA 039'),

    'direccion' => env('TICKET_DIRECCION', ''),

    'telefono' => env('TICKET_TELEFONO', ''),

    'rfc' => env('TICKET_RFC', ''),

    'mensaje_pie' => env('TICKET_MENSAJE', '¡Gracias por su preferencia!'),

    // Ancho del papel de la impresora térmica en milímetros: 80 o 58.
    'ancho_ticket' => (int) env('TICKET_ANCHO', 80),

];
