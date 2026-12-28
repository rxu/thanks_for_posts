<?php
/**
 *
 * Thanks For Posts.
 * Adds the ability to thank the author and to use per posts/topics/forum rating system based on the count of thanks.
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine

$lang = array_merge($lang, [
	'ACP_DELTHANKS'						=> 'Eliminar gracias',
	'ACP_POSTS'							=> 'Mensajes totales',
	'ACP_POSTSEND'						=> 'Mensajes con agradecimientos',
	'ACP_POSTSTHANKS'					=> 'Mensajes totales con agradecimientos',
	'ACP_THANKS'						=> 'Thanks for posts',
	'ACP_THANKS_TRUNCATE'				=> 'Limpiar la lista de gracias',
	'ACP_ALLTHANKS'						=> 'Agradecimientos que se han tenido en cuenta',
	'ACP_THANKSEND'						=> 'Agradecimientos que quedan por tener en cuenta',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Opciones de valoración',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Aquí se puede establecer la configuración predeterminada para la valoración de mensajes, los temas y foros, basado en el sistema de Gracias. <br /> Asunto (correo, temas y foros), que cuenta con el mayor número total de agradecimiento, se toma como calificación del 100%.',
	'ACP_THANKS_SETTINGS'				=> 'Configuración de gracias',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Aqui puede ajustar valores personalziados para Thanks for posts.',
	'ACP_THANKS_REFRESH'				=> 'Actualizar contadores',
	'ACP_UPDATETHANKS'					=> 'Registro de agradecimientos actualizado',
	'ACP_USERSEND'						=> 'Sigue los usuarios que agredecieron',
	'ACP_USERSTHANKS'					=> 'Usuarios totales que agradecieron',

	'GRAPHIC_OPTIONS'					=> 'Opciones gráficas',


	'LOG_CONFIG_THANKS'					=> 'Configuración de Thanks for Post actualizada',

	'REFRESH'							=> 'Refrescar',
	'REMOVE_THANKS'						=> 'Eliminar gracias',
	'REMOVE_THANKS_EXPLAIN'				=> 'Si los usuarios pueden eliminar gracias',


	'THANKS_AJAX_ENABLE'				=> 'Enable Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'If enabled, thanking and removing thanks will be carried out without page reload.',
	'THANKS_COUNTERS_VIEW'				=> 'Contadores de agradecimiento',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Si se activa, el bloque de información sobre el autor mostrará el número de gracias dadas y recibidas',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Mostrar calificación en los foros',
	'THANKS_GLOBAL_POST'				=> 'Agradecimiento en Anuncio Global',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Si está activado, el AGradecimiento en Anuncio Globar estará activado.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Si está activado, se mostrará la calificación en la lista de foros',
	'THANKS_INFO_PAGE'					=> 'Imformación',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Si se activa, después de la emisión y cancelación de gracias muestra mensajes de información',
	'THANKS_NUMBER'						=> 'Número de agradecimientos en la lista de perfil',
	'THANKS_NUMBER_EXPLAIN'				=> 'Número máximo de gratitud que aparecera en el prifl. <br /> <strong> Recuerde que el consumo se notará si este valor se establece en más de 250. </strong>',
	'THANKS_NUMBER_DIGITS'				=> 'El número de decimales para votar',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Especifique el número de decimales para la calificación de valor',
	'THANKS_NUMBER_ROW_REPUT'			=> 'El número de filas en el Top para votar',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Especifique el número de filas que se mostraran en en la claficación de  número de mensajes de Top, los temas y foros',
	'THANKS_NUMBER_POST'				=> 'Número de gracias en la lista en los mensajes',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Número máximo de gracia mostrdo cuando se ve un tema. <br /> <strong> Recuerde que la carga del servidor  se notará si este valor se establece en más de 250. </strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Sólo en el primer mensaje del tema',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Si está activado, se puede dar las gracias sólo el primer mensaje del tema',
	'THANKS_POST_REPUT_VIEW'			=> 'Mostrar mensajes de valoración',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Si está activado, se mostrará el valor de clasificación para los puestos al visualizar un tema',
	'THANKS_POSTLIST_VIEW'				=> 'Lista de gracias en el mensaje',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Si está activado,  se mostrará la lista de usuarios que han dado las gracias al autor del tema. <br/>  Tenga en cuenta que esta opción sería efectiva si el administrador ha habilitado el permiso para dar gracias por el mensaje en ese foro.',
	'THANKS_PROFILELIST_VIEW'			=> 'Lista de gracias en el perfil',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Si esta opción está activada, completa información de agradecimiento, incluyendo el número de agradecimiento y cuando un usuario que ha recibido  agradecimientos ,se mostraran.',
	'THANKS_REFRESH'					=> 'Actualizar contadores de gracias',
	'THANKS_REFRESH_EXPLAIN'			=> 'Aquí puede actualizar los contadores de gracias después de una eliminación masiva de mensajes/temas/usuarios, división/fusión de temas, activación/desactivación de Anuncios globales, habilitar/deshabilitar la opción «Solo para el primer mensaje del tema», cambiar los autores de los mensajes, etc. Esto puede tardar algún tiempo.<br /><strong>¡Atención!<br /> - ¡La actualización borrará todas las gracias de los mensajes de invitados!<br /> - ¡La actualización borrará todas las gracias de los Anuncios globales si la opción «Gracias en anuncios globales» está DESACTIVADA!<br /> - ¡La actualización borrará todas las gracias de todos los mensajes excepto el primer mensaje del tema si la opción «Solo para el primer mensaje del tema» está ACTIVADA!</strong>',
	'THANKS_REFRESH_MSG'				=> 'El cache de actualizaciones puede tardar unos minutos. Todas las entradas incorrectas de agradecimientos sera borradas! <br /> Esta acción no es reversible!',
	'THANKS_REFRESHED_MSG'				=> 'Contadores de actualización',
	'THANKS_REPUT_GRAPHIC'				=> 'Representación gráfica de la calificación',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Si está activado, el valor de la calificación se mostrará como una barra de progreso o como estrellas.',
	'THANKS_REPUT_HEIGHT'				=> 'Tamaño del gráfico de calificación',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Altura de la barra de progreso o tamaño de las estrellas en píxeles.',
	'THANKS_REPUT_LEVEL'				=> 'Niveles de la escala de calificación',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Para estrellas: el número de iconos. Para la barra de progreso: el ancho de la barra se calcula como niveles × tamaño.',
	'THANKS_TIME_VIEW'					=> 'Fecha de las gracias',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Si se activa, en el mensaje se mostrará la fecha de las  gracias',
	'THANKS_TOP_NUMBER'					=> 'Número de usuarios en el Top',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Especifique el número de usuarios para mostrar en el Top. 0 - Para desactivar la lista TOP.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Mostrar valoración de tema',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Si se incluye, se mostrará la calificación para el tema durante la visualización de un foro ',
	'TRUNCATE'							=> 'Limpiar',
	'TRUNCATE_THANKS'					=> 'Limpiar la lista de gracias',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Este procedimiento limpia los conadores de gracias (elimina todos las gracias publicadas). <br /> La acción no es reversible!',
	'TRUNCATE_THANKS_MSG'				=> 'Contadores de gracias limpiados.',
	'REFRESH_THANKS_CONFIRM'			=> '¿Realmente desea actualizar los contadores de Gracias?',
	'TRUNCATE_THANKS_CONFIRM'			=> '¿Realmente desea limpiar el contador de Gracias?',
	'TRUNCATE_NO_THANKS'				=> 'Operación cancelada',
	'THANKS_ICON'						=> 'Icono de agradecimiento',
	'THANKS_ICON_EXPLAIN'				=> 'Seleccione el icono de Font Awesome para el botón de agradecimiento.',
	'THANKS_ICON_CUSTOM'				=> 'Icono personalizado',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Opcional. Introduzca una clase de Font Awesome para usarla en lugar del icono seleccionado.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Por ejemplo: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Icono tras dar las gracias',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Opcional. Déjelo vacío para usar el mismo icono que el principal de agradecimiento.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Icono personalizado tras dar las gracias',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Opcional. Introduzca una clase de Font Awesome para usarla en lugar del icono de agradecido seleccionado.',
	'THANKS_ICON_SAME'					=> 'Igual que el icono principal',
	'THANKS_ICON_COLOR'					=> 'Color del icono',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Color del icono en formato HEX. Déjelo vacío para heredar el color del estilo actual.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Color del icono tras dar las gracias',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Opcional. Déjelo vacío para usar el color principal del icono.',
	'THANKS_ICON_COLOR_HEX'				=> 'Solo HEX, p. ej. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'El color del icono debe especificarse en formato HEX: #RGB o #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'La clase del icono debe ser una clase de Font Awesome, por ejemplo fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Aspecto del icono de agradecimiento',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Pulgar arriba (contorno)',
	'THANKS_ICON_THUMBS_UP'				=> 'Pulgar arriba',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Pulgar abajo (contorno)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Pulgar abajo',
	'THANKS_ICON_HEART_O'				=> 'Corazón (contorno)',
	'THANKS_ICON_HEART'					=> 'Corazón',
	'THANKS_ICON_STAR_O'				=> 'Estrella (contorno)',
	'THANKS_ICON_STAR'					=> 'Estrella',
	'THANKS_ICON_CHECK'					=> 'Marca',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Marca en un círculo',
	'THANKS_ICON_PLUS'					=> 'Más',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Más en un círculo',
	'THANKS_ICON_SMILE_O'				=> 'Sonrisa',
	'THANKS_ICON_TROPHY'				=> 'Trofeo',
	'THANKS_ICON_HAND_UP'				=> 'Mano levantada',
	'THANKS_ICON_GIFT'					=> 'Regalo',
	'THANKS_SHOW_COUNT'					=> 'Mostrar el contador de agradecimientos',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Muestra el número de agradecimientos junto al icono para todos, incluidos los invitados y el autor del mensaje.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Visualización del mensaje',
	'THANKS_DISPLAY_STYLE'				=> 'Visualización del botón y la lista de agradecimientos',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Elija el botón clásico con la lista de agradecimientos integrada o la píldora con el contador que abre la lista completa en una ventana modal.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Píldora con contador',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Botón y lista clásicos',
	'THANKS_LIST_MODAL'					=> 'Abrir la lista de agradecimientos en una ventana modal',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Si está activado, la lista completa de agradecimientos puede abrirse en una ventana modal. En la vista clásica, la lista integrada permanece bajo el mensaje y su texto «... y N más» abre la ventana modal; en la vista de píldora, el contador abre la ventana modal. Si está desactivado, la lista se muestra bajo el mensaje y la opción de borrar permanece en la lista.',
	'THANKS_MODAL_PER_PAGE'				=> 'Usuarios por página en la ventana modal de agradecimientos',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Número de usuarios cargados a la vez en la ventana modal y en la página alternativa.',
	'THANKS_REPUT_STYLE'				=> 'Estilo de visualización de la valoración',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Elija cómo se muestra la valoración: una barra de progreso o una fila de iconos.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Barra de progreso',
	'THANKS_REPUT_STYLE_STARS'			=> 'Estrellas (iconos)',
	'THANKS_REPUT_ICON'					=> 'Icono de valoración',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Icono de Font Awesome usado para el estilo de estrellas.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Icono de valoración personalizado',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Opcional. Una clase de Font Awesome, por ejemplo fa-heart. Sustituye al icono seleccionado arriba. Solo se aplica al estilo de estrellas.',
	'THANKS_REPUT_COLOR'				=> 'Color de relleno de la valoración',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Color de la parte rellena de la barra o de las estrellas activas. Déjelo vacío para usar el color predeterminado.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Color de fondo de la valoración',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Color de la parte no rellena de la barra o de las estrellas inactivas. Déjelo vacío para usar el color predeterminado.',
	'THANKS_REPUT_PREVIEW'				=> 'Vista previa de la valoración',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Una vista previa en directo del estilo, icono, tamaño y colores seleccionados al 60 %.',
	'REFRESH_THANKS'					=> 'Actualizar los contadores de agradecimientos',
	'THANKS_REQUIRES_PHPBB'			=> 'Agradecimientos requieren phpBB %1$s o superior.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'Agradecimientos no es compatible con phpBB %1$s o superior.',
]);
