<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.

/**
 * Spanish language strings for local_cohortsync.
 *
 * @package    local_cohortsync
 * @copyright  2026 Bernardo Neto <bernardoneto@unifor.br>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['back'] = 'Atrás';
$string['cleanup_complete'] = '✅ ¡Limpieza completada!';
$string['cleanup_desc'] = 'Elimina automáticamente a los usuarios que ya no están matriculados en cursos de la categoría de la cohorte ni de ninguna de sus subcategorías.';
$string['cleanup_heading'] = 'Limpieza de usuarios de las cohortes';
$string['cleanup_menu'] = '🧹 Limpieza de cohortes';
$string['cleanup_note'] = '<strong>⚠️ Nota:</strong> esta acción normalmente se realiza de forma automática cuando se da de baja a los usuarios. Utilice esta página solo para una limpieza manual.';
$string['cleanup_removedfrom'] = 'Cohorte <strong>{$a->name}</strong>: {$a->count} usuario(s) eliminado(s)';
$string['cleanup_run'] = '🧹 Ejecutar limpieza manual';
$string['cleanup_running'] = 'Ejecutando la limpieza de cohortes...';
$string['cleanup_title'] = 'Limpieza de cohortes';
$string['cleanup_tool'] = 'Herramienta de limpieza';
$string['cleanup_usersremoved'] = 'Usuarios eliminados: <strong>{$a}</strong>';
$string['credits_developedby'] = 'Desarrollado por <strong>{$a}</strong>';
$string['pluginname'] = 'Sincronización de cohortes y temas de cohortes';
$string['privacy:metadata'] = 'El plugin local_cohortsync no almacena ningún dato personal.';
$string['sync_added'] = '→ {$a} usuario(s) añadido(s)';
$string['sync_category'] = 'Categoría: {$a}';
$string['sync_cohort'] = 'Cohorte: <strong>{$a}</strong>';
$string['sync_done'] = '¡Listo! {$a} usuario(s) sincronizado(s).';
$string['sync_heading'] = 'Sincronización de cohortes';
$string['sync_intro'] = 'Sincroniza a los usuarios con las cohortes según la categoría del curso. Los usuarios matriculados en cursos de <strong>subcategorías</strong> también se añaden a las cohortes de las categorías superiores.';
$string['sync_menu'] = '🔄 Sincronización manual';
$string['sync_run'] = 'Ejecutar sincronización';
$string['sync_starting'] = 'Iniciando la sincronización...';
$string['sync_title'] = 'Sincronizar cohortes';
$string['theme_col_cohort'] = 'Cohorte';
$string['theme_col_cohorttheme'] = 'Tema de la cohorte';
$string['theme_col_members'] = 'Miembros';
$string['theme_col_plugintheme'] = 'Tema (plugin)';
$string['theme_col_source'] = 'Estado/Origen';
$string['theme_disabled'] = '⚠️ Los <strong>temas de cohorte</strong> están desactivados en este sitio. Actívelos en Administración del sitio → Apariencia → Temas → Ajustes avanzados de tema → "Permitir temas en cohortes".';
$string['theme_effective'] = '✅ Tema efectivo (plugin/cohorte): <strong>{$a}</strong>';
$string['theme_heading'] = 'Configurar temas de las cohortes';
$string['theme_idnumber'] = 'ID: {$a}';
$string['theme_important'] = '💡 <strong>Importante:</strong> el "Tema (plugin)" se aplica como <strong>tema de sesión</strong> al iniciar sesión y <strong>no modifica</strong> el tema configurado en la cohorte. Para ver el cambio, el usuario debe <strong>cerrar sesión y volver a entrar</strong>.';
$string['theme_intro'] = 'Configure el tema de cada cohorte. <strong>Si se define aquí, el plugin lo aplica como tema de sesión al iniciar sesión</strong> (sin modificar la cohorte).';
$string['theme_invalid'] = 'Tema no válido ignorado para la cohorte con ID {$a->id}: {$a->theme}';
$string['theme_managecohorts'] = '📋 Gestionar cohortes';
$string['theme_menu'] = '🎨 Configurar temas de las cohortes';
$string['theme_native'] = 'Nativo';
$string['theme_note1'] = 'Si configura un "Tema (plugin)", se aplicará como <strong>tema de sesión</strong> al iniciar sesión (sin modificar la cohorte).';
$string['theme_note2'] = 'Para ver el cambio, el usuario debe <strong>cerrar sesión y volver a entrar</strong>.';
$string['theme_note3'] = 'Si el usuario pertenece a cohortes de una categoría padre y de una subcategoría, prevalece el tema de la <strong>cohorte más específica (subcategoría)</strong>. Los temas diferentes en el mismo nivel, o en categorías no relacionadas, se anulan entre sí.';
$string['theme_note4'] = 'Si el tema del plugin está vacío, Moodle puede aplicar el <strong>tema de la cohorte</strong> (si está habilitado) o el tema predeterminado del sitio.';
$string['theme_notes'] = '🎯 Notas';
$string['theme_save'] = '💾 Guardar ajustes del plugin';
$string['theme_saved'] = '✅ ¡{$a} configuración(es) de tema guardada(s) correctamente!';
$string['theme_source_cohort'] = '📋 Cohorte';
$string['theme_source_cohort_desc'] = 'Ajuste nativo';
$string['theme_source_none'] = '❌ Sin tema';
$string['theme_source_plugin'] = '🔄 Plugin';
$string['theme_source_plugin_desc'] = 'Tema de sesión (inicio de sesión)';
$string['theme_stat_cohort'] = 'Configurados en la cohorte';
$string['theme_stat_plugin'] = 'Sobrescritos en el plugin';
$string['theme_stat_total'] = 'Total de cohortes';
$string['theme_stat_withtheme'] = 'Con tema';
$string['theme_statistics'] = '📊 Estadísticas de temas';
$string['theme_title'] = 'Configurar temas';
$string['theme_usecohorttheme'] = '-- Usar el tema de la cohorte --';
