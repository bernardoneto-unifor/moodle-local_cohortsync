# Cohort synchronization and cohort themes (`local_cohortsync`)

Plugin local do Moodle que mantém as **coortes de categoria sincronizadas automaticamente com as matrículas** e aplica um **tema por coorte** no login do usuário.

Desenvolvido pela equipe de Design da DTec.

| | |
|---|---|
| Componente | `local_cohortsync` |
| Versão | v5.2 (`2026111800`) |
| Moodle | 4.5.x a 5.1.x |
| Licença | GNU GPL v3 ou posterior |

## Por que existe

No Moodle padrão, os membros de uma coorte são incluídos **manualmente** (Coortes → Atribuir) ou por upload de CSV. Quando um aluno é matriculado ou sai de um curso, alguém precisa atualizar a coorte à mão.

Com este plugin, uma coorte criada no **contexto de uma categoria** passa a refletir automaticamente quem está matriculado nos cursos daquela categoria. Como a coorte fica sempre correta, ela pode ser usada para dar a cada público uma identidade visual própria.

## Como funciona

### Regra de pertencimento

Uma coorte criada na categoria **X** contém todos os usuários com **matrícula ativa** em algum curso de **X ou de qualquer subcategoria de X**.

```
Graduação EAD                 ← coorte "Alunos Graduação EAD" (todos abaixo)
├── Direito                   ← coorte "Alunos Direito" (só Direito)
│   └── Disciplina D1
└── Administração
    └── Disciplina A1
```

Um aluno matriculado em `Disciplina D1` entra em **"Alunos Direito"** e também em **"Alunos Graduação EAD"**.

Coortes criadas no contexto **Sistema** não são sincronizadas pelo plugin.

### Entrada automática (matrícula)

Ao detectar o evento `\core\event\user_enrolment_created`, o plugin inclui o usuário em todas as coortes da categoria do curso **e das categorias acima dela**. Funciona com qualquer método de inscrição (manual, autoinscrição, CSV, integrações), pois usa a API oficial (`cohort_add_member`).

### Saída automática (desmatrícula)

Ao detectar o evento `\core\event\user_enrolment_deleted`, o plugin verifica, para cada coorte da categoria do curso e das categorias acima dela, se o usuário ainda tem **algum curso ativo na árvore daquela coorte** (a própria categoria ou suas subcategorias):

- **Sim:** o usuário permanece na coorte.
- **Não:** o usuário é removido (`cohort_remove_member`).

Exemplo: o aluno está em `Disciplina D1` (Direito) e em outro curso da raiz de Graduação EAD. Se for desmatriculado do curso da raiz, ele **continua** em "Alunos Graduação EAD", porque Direito é subcategoria de Graduação EAD.

> Suspender uma matrícula não é desmatricular: alunos suspensos continuam na coorte até a execução da **limpeza**.

### Tema por coorte (login)

No evento `\core\event\user_loggedin`, o plugin busca os temas configurados (na tela do plugin) para as coortes do usuário e aplica o resultado como **tema de sessão**. Ele não altera o campo de tema da coorte nem o perfil do usuário.

Escolha do tema:

1. Se o usuário está em coortes de uma categoria pai e de uma subcategoria, **vence a coorte mais específica** (a da subcategoria).
2. Se, depois disso, restarem temas diferentes (coortes na mesma categoria ou em ramos diferentes da árvore), **nenhum tema é forçado** e vale a resolução padrão do Moodle.
3. Se restar um único tema, ele é aplicado durante toda a sessão.

Observações:

- A mudança de tema aparece **no próximo login**.
- **Administradores do site** nunca recebem tema do plugin e nunca são incluídos automaticamente em coortes.
- Temas forçados em **curso** ou **categoria** têm prioridade sobre o tema de sessão (ordem padrão do Moodle, `$CFG->themeorder`).

## Instalação

1. Copie a pasta do plugin para `local/cohortsync`.
2. Acesse **Administração do site → Notificações** e conclua a instalação/atualização.
3. Em **Administração do site → Aparência → Temas → Configurações de tema**, marque **Permitir temas de coorte** (`allowcohortthemes`).

## Uso (passo a passo)

1. **Criar a coorte:** Administração do site → Usuários → Contas → Coortes → Adicionar nova coorte. No campo **Contexto**, escolha a **categoria** (não "Sistema"). Não é preciso atribuir usuários.
2. **Sincronizar quem já estava matriculado:** Administração do site → Plugins → Plugins locais → Cohort synchronization and cohort themes → **🔄 Manual synchronization**. A entrada automática só vale para matrículas novas; esta tela carrega as existentes. Pode ser executada várias vezes sem duplicar membros.
3. **Definir o tema:** mesma área → **🎨 Configure cohort themes** → escolher o tema em *Theme (plugin)* → **💾 Save plugin settings**. A opção *"-- Use cohort theme --"* remove a configuração do plugin.
4. **Validar:** conferir a coluna *Members* e entrar com um **aluno de teste** (não administrador), fazendo logout e login.

## Telas administrativas

| Tela | Arquivo | O que faz |
|---|---|---|
| 🎨 Configure cohort themes | `admin_themeconfig.php` | Define o tema de cada coorte e mostra estatísticas, número de membros e origem do tema (plugin ou coorte). |
| 🔄 Manual synchronization | `admin_sync.php` | Adiciona às coortes de categoria todos os usuários com matrícula ativa na categoria ou nas subcategorias. Só adiciona, não remove. |
| 🧹 Cohort cleanup | `admin_cleanup.php` | Remove dos membros quem não tem mais matrícula ativa na árvore da categoria (inclui suspensos). Atua apenas em coortes com tema configurado no plugin. |

Não há tarefas agendadas: toda a sincronização acontece por **eventos** do Moodle ou pelas telas manuais.

## Estrutura

```
local/cohortsync/
├── admin_cleanup.php        Tela de limpeza
├── admin_sync.php           Tela de sincronização manual
├── admin_themeconfig.php    Tela de temas por coorte
├── classes/
│   ├── helper.php           Regras de árvore de categorias e escolha de tema
│   ├── observer.php         Observadores de matrícula, desmatrícula e login
│   └── privacy/provider.php
├── db/
│   ├── events.php           Registro dos observadores
│   └── install.xml          Tabela local_cohortsync_config (cohortid → theme)
├── dev/apresentacao.html    Apresentação do plugin para a equipe
├── lang/en/local_cohortsync.php
├── settings.php
└── version.php
```

## Logs

As ações de entrada e saída são registradas no log de erros do PHP com o prefixo `COHORTSYNC:`.

## Histórico

- **v5.2:** coortes passam a incluir usuários de **subcategorias**; na saída, considera toda a árvore da categoria; no conflito de temas, **vence a coorte mais específica**. A sincronização manual passa a ignorar matrículas suspensas e administradores.
- **v5.1:** tema da coorte aplicado como tema de sessão no login.

## Autor

Bernardo Neto · DTec
