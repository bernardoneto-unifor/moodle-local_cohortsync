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
 * Brazilian Portuguese language strings for local_cohortsync.
 *
 * @package    local_cohortsync
 * @copyright  2026 Bernardo Neto <bernardoneto@unifor.br>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['back'] = 'Voltar';
$string['cleanup_complete'] = '✅ Limpeza concluída!';
$string['cleanup_desc'] = 'Remove automaticamente os usuários que não estão mais matriculados em cursos da categoria da coorte nem de nenhuma de suas subcategorias.';
$string['cleanup_heading'] = 'Limpeza de usuários das coortes';
$string['cleanup_menu'] = '🧹 Limpeza de coortes';
$string['cleanup_note'] = '<strong>⚠️ Observação:</strong> esta ação normalmente acontece de forma automática quando os usuários são desmatriculados. Use esta página apenas para limpeza manual.';
$string['cleanup_removedfrom'] = 'Coorte <strong>{$a->name}</strong>: {$a->count} usuário(s) removido(s)';
$string['cleanup_run'] = '🧹 Executar limpeza manual';
$string['cleanup_running'] = 'Executando a limpeza das coortes...';
$string['cleanup_title'] = 'Limpeza de coortes';
$string['cleanup_tool'] = 'Ferramenta de limpeza';
$string['cleanup_usersremoved'] = 'Usuários removidos: <strong>{$a}</strong>';
$string['credits_developedby'] = 'Desenvolvido por <strong>{$a}</strong>';
$string['pluginname'] = 'Sincronização de coortes e temas de coortes';
$string['privacy:metadata'] = 'O plugin local_cohortsync não armazena nenhum dado pessoal.';
$string['sync_added'] = '→ {$a} usuário(s) adicionado(s)';
$string['sync_category'] = 'Categoria: {$a}';
$string['sync_cohort'] = 'Coorte: <strong>{$a}</strong>';
$string['sync_done'] = 'Concluído! {$a} usuário(s) sincronizado(s).';
$string['sync_heading'] = 'Sincronização de coortes';
$string['sync_intro'] = 'Sincroniza os usuários com as coortes de acordo com a categoria do curso. Usuários matriculados em cursos de <strong>subcategorias</strong> também são adicionados às coortes das categorias superiores.';
$string['sync_menu'] = '🔄 Sincronização manual';
$string['sync_run'] = 'Executar sincronização';
$string['sync_starting'] = 'Iniciando a sincronização...';
$string['sync_title'] = 'Sincronizar coortes';
$string['theme_col_cohort'] = 'Coorte';
$string['theme_col_cohorttheme'] = 'Tema da coorte';
$string['theme_col_members'] = 'Membros';
$string['theme_col_plugintheme'] = 'Tema (plugin)';
$string['theme_col_source'] = 'Status/Origem';
$string['theme_disabled'] = '⚠️ Os <strong>temas por coorte</strong> estão desativados neste site. Ative-os em Administração do site → Aparência → Temas → Configurações avançadas de tema → "Permitir temas por coorte".';
$string['theme_effective'] = '✅ Tema efetivo (plugin/coorte): <strong>{$a}</strong>';
$string['theme_heading'] = 'Configurar temas das coortes';
$string['theme_idnumber'] = 'ID: {$a}';
$string['theme_important'] = '💡 <strong>Importante:</strong> o "Tema (plugin)" é aplicado como <strong>tema de sessão</strong> no login e <strong>não altera</strong> o tema configurado na coorte. Para ver a mudança, o usuário precisa <strong>sair e entrar novamente</strong>.';
$string['theme_intro'] = 'Configure o tema de cada coorte. <strong>Se definido aqui, o plugin o aplica como tema de sessão no login</strong> (sem alterar a coorte).';
$string['theme_invalid'] = 'Tema inválido ignorado para a coorte de ID {$a->id}: {$a->theme}';
$string['theme_managecohorts'] = '📋 Gerenciar coortes';
$string['theme_menu'] = '🎨 Configurar temas das coortes';
$string['theme_native'] = 'Nativo';
$string['theme_note1'] = 'Se você configurar um "Tema (plugin)", ele será aplicado como <strong>tema de sessão</strong> no login (sem alterar a coorte).';
$string['theme_note2'] = 'Para ver a mudança, o usuário precisa <strong>sair e entrar novamente</strong>.';
$string['theme_note3'] = 'Se o usuário pertence a coortes de uma categoria pai e de uma subcategoria, vale o tema da <strong>coorte mais específica (subcategoria)</strong>. Temas diferentes no mesmo nível, ou em categorias sem relação entre si, se anulam.';
$string['theme_note4'] = 'Se o tema do plugin estiver vazio, o Moodle pode aplicar o <strong>tema da coorte</strong> (se habilitado) ou o tema padrão do site.';
$string['theme_notes'] = '🎯 Observações';
$string['theme_save'] = '💾 Salvar configurações do plugin';
$string['theme_saved'] = '✅ {$a} configuração(ões) de tema salva(s) com sucesso!';
$string['theme_source_cohort'] = '📋 Coorte';
$string['theme_source_cohort_desc'] = 'Configuração nativa';
$string['theme_source_none'] = '❌ Sem tema';
$string['theme_source_plugin'] = '🔄 Plugin';
$string['theme_source_plugin_desc'] = 'Tema de sessão (login)';
$string['theme_stat_cohort'] = 'Configurados na coorte';
$string['theme_stat_plugin'] = 'Sobrescritos no plugin';
$string['theme_stat_total'] = 'Total de coortes';
$string['theme_stat_withtheme'] = 'Com tema';
$string['theme_statistics'] = '📊 Estatísticas de temas';
$string['theme_title'] = 'Configurar temas';
$string['theme_usecohorttheme'] = '-- Usar o tema da coorte --';
