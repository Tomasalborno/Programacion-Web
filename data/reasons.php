<?php
/**
 * Motivos de contacto.
 *
 * La clave (ej. 'opinion') es el valor que viaja en el formulario.
 * Se usa en dos lugares:
 *   - pages/contacto.php      -> genera las <option> del <select>
 *   - pages/confirmacion.php  -> valida el motivo recibido y muestra el texto contextual
 */
return [
    'opinion' => [
        'label' => 'Opinión sobre la serie',
        'reply' => 'Nos encanta leer lo que piensan los fanáticos. Tu opinión sobre la serie va a quedar registrada junto a las del resto de la comunidad.',
    ],
    'inquiry' => [
        'label' => 'Consulta general',
        'reply' => 'Revisaremos tu consulta y te responderemos a la brevedad por correo electrónico.',
    ],
    'suggestion' => [
        'label' => 'Sugerencia para el sitio',
        'reply' => 'Las sugerencias nos ayudan a mejorar el sitio. Vamos a tener en cuenta tu idea para próximas versiones.',
    ],
    'error' => [
        'label' => 'Reportar un error del sitio',
        'reply' => 'Gracias por avisarnos. Vamos a revisar el problema que describís para corregirlo lo antes posible.',
    ],
    'collaboration' => [
        'label' => 'Propuesta de colaboración',
        'reply' => 'Evaluaremos tu propuesta de colaboración y, si encaja con el proyecto, nos pondremos en contacto con vos.',
    ],
];
