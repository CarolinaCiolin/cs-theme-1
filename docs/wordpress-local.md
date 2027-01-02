# Christoph Wimmersberger no WordPress local

Base de 02/01/2027. A branch reúne o tema filho, o tema pai, o CS Blocks e o código da CW Theme Bridge 1.9.3. O conteúdo é carregado separadamente no banco local. O site público e a branch principal continuam independentes.

## Onde editar

| Alteração | Arquivo ou local |
|---|---|
| Tamanho do título e CSS compartilhado | [preview.css](../themes/cs-theme-1-christoph/assets/static/css/preview.css) do tema filho |
| Base do menu e do rodapé | [homepage.html](../themes/cs-theme-1-christoph/static/homepage.html) e [functions.php](../themes/cs-theme-1-christoph/functions.php) |
| Ajustes do menu, rodapé e seleção dos templates | [cw-theme-bridge.php](../plugins/cw-theme-bridge/cw-theme-bridge.php) |
| Organização dos depoimentos, apresentação e tabelas | [presentation.php](../plugins/cw-theme-bridge/presentation.php) e [bridge.css](../plugins/cw-theme-bridge/assets/bridge.css) |
| Vídeos dos artigos e integração com Complianz | [blog-video-repair.php](../plugins/cw-theme-bridge/blog-video-repair.php) e [media.php](../plugins/cw-theme-bridge/media.php) |
| Textos atuais das páginas, posts e título principal | Gutenberg, no banco do WordPress |
| Regras de consentimento, SEO, menus atribuídos e personalizações | Configurações próprias da instalação |

Quando uma página tem conteúdo no editor, a Bridge carrega o template dela com os blocos do WordPress. Editar o HTML estático ou a pasta docs não atualiza esses textos. Para conferir as alterações use o WordPress local.

## Preparar uma cópia de teste

1. Crie um Codespace privado a partir desta branch. Se já usa um Codespace, alterne para esta branch e reconstrua o contêiner. Use uma base de testes nova, com a porta 8080 privada. O arquivo de configuração monta a Bridge sem ativá-la automaticamente.
2. Na raiz do projeto crie a pasta `.local` e copie a exportação WXR do próprio site para `.local/wordpress.xml`. Deixe o arquivo fora da pasta pública do servidor. Não publique o XML e não use exportações desconhecidas.
3. Para testar o vídeo local, copie do pacote privado da Bridge 1.9.3 apenas `jana-1.mp4` e `jana-1.jpg` para `plugins/cw-theme-bridge/assets/video/`. O repositório contém o player HTML. Os dois arquivos de mídia e a pasta `.local` são ignorados pelo Git. Confirme com `git status` antes de enviar mudanças.
4. Execute no terminal do Codespace. A primeira execução do importador só mostra o que será criado.

```bash
cd /workspaces/cs-theme-1
wp --path=/var/www/html --allow-root plugin activate cw-theme-bridge
wp --path=/var/www/html --allow-root --user=csadmin eval-file tools/wordpress-local.php .local/wordpress.xml
```

5. Confira a contagem. A exportação de 02/01/2027 inclui 10 páginas e 2 posts publicados. Para gravar no banco local use o comando abaixo.

```bash
wp --path=/var/www/html --allow-root --user=csadmin eval-file tools/wordpress-local.php .local/wordpress.xml aplicar
```

6. Abra a porta 8080. Confira o título, a Erstanalyse, os dois depoimentos na página inicial e em Über mich, as tabelas e as incorporações nos dois artigos. Em um WordPress local fora do Codespaces, adapte o caminho do WordPress e o usuário. O ambiente deve ser local com PHP 8.1 ou superior, SimpleXML, WP-CLI e o tema filho ativo.

## Limites da importação

O script prepara apenas páginas e posts publicados sem senha. Mantém o conteúdo de registros já criados pelo script e interrompe se houver conflito de slug com outro conteúdo. Define home e blog como as páginas de início e de posts, e desencoraja a indexação. Não copie o script para produção. Para testar outra exportação, use uma base de testes nova.

As imagens dos blocos usam as URLs públicas de origem. O XML lista 11 anexos, sem incluir os arquivos binários. A importação não cria contas, comentários, rascunhos, menus ou cópias da biblioteca de mídia. Preserva campos selecionados de título e descrição do Rank Math e os atributos usados pelo template. Mantém os caminhos locais dos artigos na raiz. A configuração dos plugins precisa ser reproduzida separadamente. Sem o Complianz configurado, conteúdos externos podem carregar imediatamente e a página de cookies pode ficar incompleta.

## Próxima atualização do site

- Antes de substituir arquivos compare as pastas instaladas com esta branch e guarde um backup privado dos arquivos e do banco. A comparação pública não verifica os arquivos PHP do servidor.
- Para uma mudança apenas no CSS do tema filho, gere um ZIP com a pasta raiz `cs-theme-1-christoph/`. Mantenha a Bridge instalada. Para alterações da Bridge, gere outro ZIP com a pasta `cw-theme-bridge/` e inclua as mídias autorizadas. O ZIP automático do GitHub não inclui o vídeo nem sua capa.
- A regra de título acima de 900 px foi incorporada ao tema filho. O CSS adicional atual do Personalizador pode prevalecer sobre mudanças futuras. Só remova a regra duplicada depois de verificar que o tema atualizado a carrega.
- Teste antes em homologação. Após instalar, limpe o cache e os CSS/JS otimizados do LiteSpeed e depois o cache da Hostinger. Valide o site sem login, a navegação no celular e o consentimento antes e depois de aceitar e revogar. A publicação do código não importa nem sobrescreve os textos do editor.
