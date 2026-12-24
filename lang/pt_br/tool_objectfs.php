<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.
//

/**
 * Strings for component 'tool_objectfs', language 'pt_br'.
 *
 * @package   tool_objectfs
 * @author    Kenneth Hendricks <kennethhendricks@catalyst-au.net>
 * @copyright Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['backportfiletypesclass'] = 'O backport MDL-53240 está ausente. Acompanhe https://github.com/catalyst/moodle-tool_objectfs#applying-core-patches';
$string['cachedef_gcssignedurl'] = 'URLs assinadas do Cloud Storage';
$string['cachedef_gcstoken'] = 'Tokens de acesso do Cloud Storage';
$string['cachedef_openstack_authtoken'] = 'Token de autenticação do OpenStack';
$string['cachedef_storedown'] = 'Última vez em que o armazenamento de objetos não respondeu';
$string['check:connection:error'] = 'Não foi possível estabelecer conexão com o armazenamento de objetos: {$a}';
$string['check:connection:na'] = 'Nenhum cliente de armazenamento de objetos está configurado';
$string['check:connection:ok'] = 'A conexão com o armazenamento de objetos está funcionando';
$string['check:locationbits:complete'] = 'Migração dos bits de localização concluída';
$string['check:locationbits:inprogress'] = 'Migração dos bits de localização em andamento';
$string['check:locationbits:progress'] = 'Progresso (linhas feitas / total)';
$string['check:proxyrangerequestsdisabled'] = 'As requisições de faixa por proxy não podem ser testadas com a configuração atual.';
$string['check:tagging:error'] = 'Erro ao tentar etiquetar o objeto';
$string['check:tagging:migrationerror'] = 'Tarefa(s) de migração de etiquetas de objeto com faildelay > 0';
$string['check:tagging:migrationok'] = 'Tarefas de migração de etiquetas de objeto em ordem';
$string['check:tagging:na'] = 'Etiquetagem não ativada ou não suportada pelo sistema de arquivos';
$string['check:tagging:ok'] = 'Etiquetagem de objetos em ordem';
$string['check:tagging:syncerror'] = 'Há objetos com erro de sincronização de etiquetas';
$string['check:tagging:syncok'] = 'Nenhum objeto relatando erro de sincronização';
$string['check:tokenexpiry:expired'] = 'O token expirou há {$a->dayssince} dias. Expirou em {$a->time}';
$string['check:tokenexpiry:expiresin'] = 'O token expira em {$a->dayssince} dias, em {$a->time}';
$string['check:tokenexpiry:na'] = 'A verificação de expiração do token não está implementada para este sistema de arquivos, ou nenhum token está definido';
$string['check_objects_location_task'] = 'Tarefa de verificação da localização dos objetos do sistema de arquivos de objetos';
$string['checkconnection'] = 'Situação da conexão com o armazenamento de objetos';
$string['checkproxy_range_request'] = 'Proxy de requisição de faixa com URL pré-assinada';
$string['checks3_sdkcreds'] = 'Cadeia de provedores de credenciais do SDK';
$string['checktagging_migration_status'] = 'Situação da migração de etiquetas de objeto';
$string['checktagging_status'] = 'Etiquetagem de objetos';
$string['checktagging_sync_status'] = 'Situação da sincronização de etiquetas de objeto';
$string['checktoken_expiry'] = 'Expiração do token';
$string['client_not_available'] = 'O cliente remoto configurado não está disponível. Verifique se ele está instalado corretamente.';
$string['delete_external_object_task'] = 'Excluir um objeto do armazenamento externo';
$string['delete_local_empty_directories_task'] = 'Tarefa de exclusão de diretórios locais vazios do sistema de arquivos de objetos';
$string['delete_local_objects_task'] = 'Tarefa de exclusão de objetos locais do sistema de arquivos de objetos';
$string['delete_orphaned_object_metadata_task'] = 'Tarefa de exclusão de metadados órfãos do sistema de arquivos de objetos';
$string['externaldeletefailed'] = 'O armazenamento externo não excluiu o objeto {$a}. A exclusão será tentada novamente.';
$string['filename:missingfiles'] = 'missingfiles';
$string['fixturefilemissing'] = 'O arquivo de fixture está ausente';
$string['generate_status_report_task'] = 'Tarefa de geração do relatório de situação dos objetos';
$string['not_enabled'] = 'As tarefas em segundo plano do sistema de arquivos de objetos não estão ativadas. Nenhum objeto mudará de localização até que estejam.';
$string['object_status:count'] = 'Objetos';
$string['object_status:delta:a'] = 'Delta (filedir - objectfs)';
$string['object_status:delta:b'] = 'Delta (objectfs - filedir)';
$string['object_status:filedir'] = 'Filedir';
$string['object_status:filedir:count'] = 'Contagem de arquivos';
$string['object_status:filedir:update'] = 'Atualizar estatísticas';
$string['object_status:last_run'] = 'Este relatório foi gerado em {$a}';
$string['object_status:location'] = 'Localização do objeto';
$string['object_status:location:deltacount'] = 'Delta (contagem)';
$string['object_status:location:deltasize'] = 'Delta (tamanho)';
$string['object_status:location:deltasizechart'] = 'Delta (MB)';
$string['object_status:location:duplicated'] = 'Duplicado no filedir e no armazenamento externo';
$string['object_status:location:duplicatedcount'] = 'Duplicados (contagem)';
$string['object_status:location:duplicatedsize'] = 'Duplicados (tamanho)';
$string['object_status:location:duplicatedsizechart'] = 'Duplicados (MB)';
$string['object_status:location:error'] = 'Ausente do filedir e do armazenamento externo (<a href="/admin/tool/objectfs/missing_files.php">ver arquivos</a>)';
$string['object_status:location:external'] = 'Somente no armazenamento externo';
$string['object_status:location:externalcount'] = 'Externos (contagem)';
$string['object_status:location:externalsize'] = 'Externos (tamanho)';
$string['object_status:location:externalsizechart'] = 'Externos (MB)';
$string['object_status:location:filedircount'] = 'Filedir (contagem)';
$string['object_status:location:filedirsize'] = 'Filedir (tamanho)';
$string['object_status:location:filedirsizechart'] = 'Filedir (MB)';
$string['object_status:location:local'] = 'Marcado como somente no filedir';
$string['object_status:location:localcount'] = 'Locais (contagem)';
$string['object_status:location:localsize'] = 'Locais (tamanho)';
$string['object_status:location:localsizechart'] = 'Locais (MB)';
$string['object_status:location:missingcount'] = 'Erro (contagem)';
$string['object_status:location:missingsize'] = 'Erro (tamanho)';
$string['object_status:location:missingsizechart'] = 'Erro (MB)';
$string['object_status:location:orphaned'] = 'Marcado como órfão (fora da tabela {files})';
$string['object_status:location:orphanedcount'] = 'Órfãos (contagem)';
$string['object_status:location:orphanedsize'] = 'Órfãos (tamanho)';
$string['object_status:location:orphanedsizechart'] = 'Órfãos (MB)';
$string['object_status:location:orphanedsizeunknown'] = 'Desconhecido';
$string['object_status:location:total'] = 'Total';
$string['object_status:location:totalcount'] = 'Total (contagem)';
$string['object_status:location:totalsize'] = 'Total (tamanho)';
$string['object_status:location:totalsizechart'] = 'Total (MB)';
$string['object_status:location:unknown'] = 'Localização do objeto desconhecida';
$string['object_status:locationhistory'] = 'Histórico de localização dos objetos';
$string['object_status:log_size'] = 'Tamanho do log';
$string['object_status:mime_type'] = 'Tipo MIME';
$string['object_status:never_run'] = 'A tarefa que gera este relatório ainda não foi executada.';
$string['object_status:page'] = 'Situação dos objetos';
$string['object_status:runningsize'] = 'Total acumulado';
$string['object_status:size'] = 'Tamanho total';
$string['object_status:tag_count'] = 'Etiquetas de objeto';
$string['orphan_objects_task'] = 'Tarefa de objetos órfãos do sistema de arquivos de objetos';
$string['page:missingfiles'] = 'Arquivos ausentes do filedir e do armazenamento externo';
$string['pleaseselect'] = 'Selecione';
$string['pluginname'] = 'Sistema de arquivos em armazenamento de objetos';
$string['pluginsettings'] = 'Configurações do plugin';
$string['presignedurl_testing:checkclientsettings'] = 'Verifique as configurações do cliente em ';
$string['presignedurl_testing:checkconnectionsettings'] = 'Verifique as configurações de conexão em ';
$string['presignedurl_testing:checkfssettings'] = 'Verifique as configurações do sistema de arquivos em ';
$string['presignedurl_testing:downloadfile'] = 'Baixar arquivo';
$string['presignedurl_testing:fileiniframe'] = 'arquivo em Iframe';
$string['presignedurl_testing:iframesnotsupported'] = 'O seu navegador não suporta IFrames';
$string['presignedurl_testing:objectfssettings'] = 'Configurações do Objectfs';
$string['presignedurl_testing:openinbrowser'] = 'Abrir arquivo no navegador';
$string['presignedurl_testing:page'] = 'Teste de URL pré-assinada';
$string['presignedurl_testing:presignedurlsnotsupported'] = 'URLs pré-assinadas não são suportadas pelo sistema de arquivos de armazenamento escolhido.';
$string['presignedurl_testing:test1'] = '1) Teste os links abaixo para baixar o arquivo com o contenthash como nome:';
$string['presignedurl_testing:test2'] = '2) Teste os links abaixo para baixar o arquivo com o nome original:';
$string['presignedurl_testing:test3'] = '3) Teste os links abaixo para abrir o conteúdo embutido:';
$string['presignedurl_testing:test4'] = '4) Neste bloco os IFrames devem estar visíveis e funcionando:';
$string['presignedurl_testing:test5'] = '5) Teste o cabeçalho Expires usando IFrames:';
$string['privacy:metadata'] = 'O plugin tool objectfs não armazena nenhum dado pessoal.';
$string['pull_objects_from_storage_task'] = 'Tarefa de download de objetos do sistema de arquivos de objetos';
$string['push_objects_to_storage_task'] = 'Tarefa de upload do sistema de arquivos de objetos';
$string['rangerequestfailed'] = '<strong>URL</strong>: {$a->url}<br><strong>Código HTTP</strong>: {$a->httpcode}<br><strong>Detalhes</strong>: {$a->details}';
$string['recover_error_objects_task'] = 'Tarefa de recuperação de objetos com erro';
$string['settings'] = 'Configurações';
$string['settings:aws:base_url'] = 'URL base';
$string['settings:aws:base_url_help'] = 'URL alternativa para cnames ou endpoints compatíveis com S3. Deixe em branco para uso normal do S3.';
$string['settings:aws:bucket'] = 'Bucket';
$string['settings:aws:bucket_acl'] = 'ACL do bucket';
$string['settings:aws:bucket_acl_help'] = 'Permissão de acesso dos arquivos criados dentro do bucket S3.';
$string['settings:aws:bucket_help'] = 'Bucket do Amazon S3 onde guardar os arquivos.';
$string['settings:aws:header'] = 'Configurações do Amazon S3';
$string['settings:aws:key'] = 'Chave';
$string['settings:aws:key_help'] = 'Credencial de chave do Amazon S3.';
$string['settings:aws:key_prefix'] = 'Prefixo a usar no bucket';
$string['settings:aws:key_prefix_help'] = 'Prefixo a usar dentro do bucket do Amazon S3. Quando definido, precisa terminar com barra. Deixe em branco para usar a raiz do bucket.';
$string['settings:aws:region'] = 'região';
$string['settings:aws:region_help'] = 'Região do gateway da API do Amazon S3.';
$string['settings:aws:sdkcredserror'] = 'Credenciais da AWS não encontradas na cadeia de provedores de credenciais. Usar a cadeia sem credenciais é inseguro; use uma chave e um segredo do S3. Acompanhe a <a href="https://docs.aws.amazon.com/sdk-for-php/v3/developer-guide/guide_credentials.html">documentação da AWS</a>.';
$string['settings:aws:sdkcredsok'] = 'Credenciais da AWS encontradas na cadeia de provedores de credenciais.';
$string['settings:aws:secret'] = 'Segredo';
$string['settings:aws:secret_help'] = 'Credencial de segredo do Amazon S3.';
$string['settings:aws:usesdkcreds'] = 'Usar a cadeia padrão de provedores de credenciais para encontrar as credenciais da AWS';
$string['settings:azure:accountname'] = 'Nome da conta';
$string['settings:azure:accountname_help'] = 'O nome da conta de armazenamento.';
$string['settings:azure:container'] = 'Nome do contêiner';
$string['settings:azure:container_help'] = 'O nome do contêiner que guardará os blobs.';
$string['settings:azure:header'] = 'Configurações do Azure Blob Storage';
$string['settings:azure:sastoken'] = 'Shared Access Signature';
$string['settings:azure:sastoken_help'] = 'Esta Shared Access Signature deve ter somente estas duas capacidades: leitura e escrita.';
$string['settings:batchsize'] = 'Número de arquivos em um lote';
$string['settings:batchsize_help'] = 'Número de arquivos a transferir em uma execução do cron';
$string['settings:checksheader'] = 'Verificações';
$string['settings:clientnotavailable'] = 'O cliente do sistema de arquivos atual não está disponível. Instale as dependências necessárias se este é o cliente de armazenamento de objetos desejado.';
$string['settings:clientselection:filesystemnotdefined'] = 'O $CFG->alternative_file_system_class precisa estar definido no config.php do seu Moodle';
$string['settings:clientselection:fsapinotbackported'] = 'A API de sistema de arquivos (MDL-46375) não teve backport. Acompanhe a seção <a href="https://github.com/catalyst/moodle-tool_objectfs#backporting">Backporting</a> do README.';
$string['settings:clientselection:header'] = 'Escolha do sistema de arquivos de armazenamento';
$string['settings:clientselection:mismatchfilesystem'] = 'Esta configuração deve corresponder ao $CFG->alternative_file_system_class';
$string['settings:clientselection:title'] = 'Sistema de arquivos de armazenamento';
$string['settings:clientselection:title_help'] = 'O sistema de arquivos de armazenamento. Ele também é o sistema de arquivos ativo para as tarefas em segundo plano.';
$string['settings:connectionfailure'] = 'Não foi possível estabelecer conexão com o armazenamento de objetos. {$a}';
$string['settings:connectionreadfailure'] = 'Não foi possível ler o arquivo de verificação de conexão do armazenamento de objetos. ';
$string['settings:connectionsuccess'] = 'Foi possível estabelecer conexão com o armazenamento de objetos. ';
$string['settings:consistencydelay'] = 'Atraso de consistência';
$string['settings:consistencydelay_help'] = 'Por quanto tempo um objeto precisa ter existido depois de transferido para o armazenamento externo de objetos antes de ser candidato à exclusão local.';
$string['settings:deleteerror'] = 'Não foi possível excluir o arquivo de verificação de permissões do armazenamento de objetos. ';
$string['settings:deleteexternal'] = 'Excluir objetos externos';
$string['settings:deleteexternal_help'] = 'Exclui os objetos externos quando o arquivo é excluído no Moodle. Isso não é recomendado se você pretende compartilhar um armazenamento de objetos entre vários ambientes, mas é um requisito para conformidade com o GDPR.
<br/>Excluir o arquivo externo na limpeza de órfãos — exclui o arquivo externo quando a tarefa de exclusão de metadados órfãos roda.
<br/>Excluir completamente — manda o armazenamento externo excluir o arquivo imediatamente, ou logo depois por uma tarefa em segundo plano quando há uma transação de banco de dados aberta ou o armazenamento não responde (use com cuidado: se o mesmo arquivo estiver sendo enviado enquanto é excluído, podem ocorrer problemas).';
$string['settings:deletelocal'] = 'Excluir objetos locais';
$string['settings:deletelocal_help'] = 'Exclui os objetos locais quando eles já estão no armazenamento externo de objetos, depois do atraso de consistência.';
$string['settings:deletesuccess'] = 'Foi possível excluir o arquivo do armazenamento de objetos — não é recomendado que o usuário tenha permissão de exclusão. ';
$string['settings:do:header'] = 'Configurações do DigitalOcean Spaces';
$string['settings:do:key'] = 'Chave';
$string['settings:do:key_help'] = 'Credencial de chave do DO Spaces.';
$string['settings:do:region'] = 'Região';
$string['settings:do:region_help'] = 'Região do gateway da API do DO Spaces.';
$string['settings:do:secret'] = 'Segredo';
$string['settings:do:secret_help'] = 'Credencial de segredo do DO Spaces.';
$string['settings:do:space'] = 'Space';
$string['settings:do:space_help'] = 'Space do DO onde guardar os arquivos.';
$string['settings:enablelogging'] = 'Ativar registro em tempo real';
$string['settings:enablelogging_help'] = 'Ativa ou desativa o registro do sistema de arquivos. Escreve informação de diagnóstico no log de erros do PHP. ';
$string['settings:enabletasks'] = 'Ativar as tarefas de transferência em segundo plano';
$string['settings:enabletasks_help'] = 'Ativa ou desativa as tarefas do sistema de arquivos de objetos que movem arquivos entre o filedir e o armazenamento externo de objetos. Enquanto estiverem desativadas, o relatório de status dos objetos não é gerado e a limpeza de órfãos não exclui nada do armazenamento externo.';
$string['settings:error:numeric'] = 'Informe um número maior ou igual a 0.';
$string['settings:filedirreport'] = 'Comparar o relatório com o filedir';
$string['settings:filedirreport_help'] = 'Conta os arquivos em disco sempre que o relatório de status dos objetos é gerado e mostra a diferença em relação aos objetos registrados.

- **Ativado**: o relatório lê todas as entradas de arquivo do filedir. Em um filedir grande, principalmente em armazenamento de rede, isso demora e deixa a leitura de arquivos mais lenta para todos.
- **Desativado**: o relatório é feito somente com o banco de dados, sem as linhas "Filedir" e "Delta".

**Exemplo:** ative para procurar arquivos que o Moodle não registra mais, espere o próximo relatório e desative.';
$string['settings:filetransferheader'] = 'Configurações de transferência de arquivos';
$string['settings:fulldelete'] = 'Excluir completamente';
$string['settings:gcs:autherror'] = 'A autenticação no Google Cloud falhou: {$a}';
$string['settings:gcs:authmode'] = 'Autenticação';
$string['settings:gcs:authmode_help'] = 'Como o Moodle se autentica no Cloud Storage. Conta de serviço anexada: a conta de serviço da VM, da carga de trabalho no GKE ou do serviço no Cloud Run, pelo servidor de metadados; nenhuma chave fica guardada no Moodle. Arquivo de chave de conta de serviço: uma chave JSON neste servidor, para hosts fora do Google Cloud. Chave HMAC: um ID de acesso e um segredo. Salve a página depois de mudar para ver os campos do método escolhido.';
$string['settings:gcs:authmode_hmac'] = 'Chave HMAC';
$string['settings:gcs:authmode_keyfile'] = 'Arquivo de chave de conta de serviço';
$string['settings:gcs:authmode_metadata'] = 'Conta de serviço anexada (servidor de metadados)';
$string['settings:gcs:bucket'] = 'Bucket';
$string['settings:gcs:bucket_help'] = 'Nome do bucket do Cloud Storage. O acesso uniforme no nível do bucket é recomendado: o plugin não envia ACL nenhuma, então o acesso é decidido pelo IAM do bucket.';
$string['settings:gcs:bucketcheck'] = 'Bucket do Google Cloud Storage';
$string['settings:gcs:bucketcheck_error'] = 'A sondagem do Cloud Storage falhou: {$a}';
$string['settings:gcs:bucketcheck_na'] = 'O armazenamento do Google Cloud Storage não está selecionado.';
$string['settings:gcs:bucketcheck_ok'] = 'Um objeto de sondagem foi gravado sem ACL, e o Cloud Storage informou um resumo que corresponde ao conteúdo dele.';
$string['settings:gcs:cachecontrol'] = 'Cache-Control dos objetos novos';
$string['settings:gcs:cachecontrol_help'] = 'Metadado Cache-Control dado a todo objeto que este armazenamento envia, para navegadores e caches que o leem das respostas do Cloud Storage. Os objetos são nomeados pelo conteúdo e nunca mudam, então um tempo de vida longo é seguro, por exemplo "private, max-age=31536000, immutable". Somente letras, dígitos, espaços, vírgulas, = , - e _; vazio não envia nenhum. Objetos que já estão no bucket mantêm os metadados deles.';
$string['settings:gcs:cdn'] = 'Cloud CDN';
$string['settings:gcs:cdn_baseurl'] = 'URL do CDN';
$string['settings:gcs:cdn_baseurl_help'] = 'URL https do host do load balancer cujo backend bucket é este bucket, por exemplo https://media.exemplo.org. O backend bucket serve a raiz do bucket, então o prefixo de chave faz parte de todo caminho do CDN.';
$string['settings:gcs:cdn_desc'] = 'Mídia embutida dos tipos listados é servida pelo Cloud CDN com URLs assinadas; os downloads continuam com URLs assinadas do Cloud Storage. Adicione a chave de assinatura abaixo ao backend bucket. O bucket pode continuar privado: conceda à conta de serviço de preenchimento do Cloud CDN o papel Storage Object Viewer.';
$string['settings:gcs:cdn_filenames'] = 'Nomes de arquivo pelo CDN';
$string['settings:gcs:cdn_filenames_help'] = 'Assina também response-content-disposition e response-content-type nas URLs do CDN. Ative somente depois de adicionar os dois parâmetros à lista de inclusão da chave de cache do backend bucket: senão o Cloud CDN guarda o nome de arquivo de quem pediu primeiro e o serve a todos que abrirem o mesmo conteúdo.';
$string['settings:gcs:cdn_filetypes'] = 'Tipos servidos pelo CDN';
$string['settings:gcs:cdn_filetypes_help'] = 'Arquivos embutidos destes tipos passam pelo Cloud CDN. Qualquer outro arquivo, e todo download, continua com uma URL assinada do Cloud Storage.';
$string['settings:gcs:cdn_key'] = 'Chave de assinatura';
$string['settings:gcs:cdn_key_help'] = 'A chave de 16 bytes adicionada ao backend bucket, codificada em base64url como o gcloud a escreve.';
$string['settings:gcs:cdn_keyname'] = 'Nome da chave de assinatura';
$string['settings:gcs:cdn_keyname_help'] = 'Nome com que a chave foi adicionada (gcloud compute backend-buckets add-signed-url-key).';
$string['settings:gcs:cdnmisconfigured'] = 'As configurações de assinatura do Cloud CDN não são utilizáveis: a URL precisa começar com https://, o nome da chave só pode conter letras, dígitos, - e _, e a chave precisa ter 16 bytes em base64url.';
$string['settings:gcs:header'] = 'Configurações do Google Cloud Storage';
$string['settings:gcs:header_desc'] = 'Os arquivos são guardados pela API XML do Cloud Storage. Conceda à conta de serviço o papel Storage Object Admin somente no bucket; nenhum papel no nível do projeto é necessário. Um bucket já usado pelo armazenamento S3 com a URL base https://storage.googleapis.com pode ser trocado para este armazenamento sem mover objeto nenhum: copie o nome do bucket e o prefixo de chave, e então escolha autenticação HMAC com a mesma chave, ou uma conta de serviço.';
$string['settings:gcs:hmac_key'] = 'ID de acesso HMAC';
$string['settings:gcs:hmac_key_help'] = 'ID de acesso de uma chave HMAC do Cloud Storage, de preferência uma que pertença a uma conta de serviço.';
$string['settings:gcs:hmac_secret'] = 'Segredo HMAC';
$string['settings:gcs:hmac_secret_help'] = 'Segredo da chave HMAC do Cloud Storage.';
$string['settings:gcs:keyfile'] = 'Arquivo de chave';
$string['settings:gcs:keyfile_help'] = 'Caminho do arquivo de chave JSON da conta de serviço, absoluto ou relativo ao diretório de dados. Mantenha-o fora da raiz web e legível somente pelo servidor web. As URLs assinadas são assinadas com esta chave.';
$string['settings:gcs:lbcheck'] = 'Endereço do cliente atrás do load balancer';
$string['settings:gcs:lbcheck_clientip'] = 'O getremoteaddrconf lê o cabeçalho Client-IP, que qualquer cliente pode definir através do load balancer. Escolha a opção que lê somente X-Forwarded-For e REMOTE_ADDR.';
$string['settings:gcs:lbcheck_lbip'] = 'O Moodle registra todo usuário como {$a}, o load balancer. Acrescente este endereço ao reverseproxyignore.';
$string['settings:gcs:lbcheck_na'] = 'Esta requisição não veio por um proxy (sem cabeçalho X-Forwarded-For). Abra este relatório pelo load balancer para verificar.';
$string['settings:gcs:lbcheck_ok'] = 'Nesta requisição, o Moodle lê o endereço do cliente {$a} da entrada que o load balancer acrescentou. O veredito vale somente para uma requisição que veio pelo load balancer.';
$string['settings:gcs:lbcheck_shortxff'] = 'O X-Forwarded-For traz um único endereço; um load balancer do Google Cloud acrescenta dois, o do cliente e o dele mesmo.';
$string['settings:gcs:lbcheck_spoofable'] = 'O Moodle toma {$a->client} como endereço do cliente, mas o load balancer viu {$a->expected}: o reverseproxyignore cobre mais que o load balancer, então o Moodle lê um endereço que o próprio cliente forneceu.';
$string['settings:gcs:lbcheck_xffskipped'] = 'O getremoteaddrconf ignora o X-Forwarded-For, então o Moodle registra o load balancer como endereço de todo usuário.';
$string['settings:gcs:serviceaccount'] = 'E-mail da conta de serviço';
$string['settings:gcs:serviceaccount_help'] = 'E-mail da conta de serviço anexada; deixe vazio para lê-lo do servidor de metadados. Ela assina as URLs assinadas pela API IAM Credentials, então precisa do papel Service Account Token Creator sobre si mesma.';
$string['settings:gcs:signing_cdn'] = 'Cloud CDN para mídia, Cloud Storage para o resto';
$string['settings:gcs:signing_storage'] = 'Cloud Storage';
$string['settings:generalheader'] = 'Configurações gerais';
$string['settings:handlernotset'] = 'O $CFG->alternative_file_system_class não está definido; o sistema de arquivos não conseguirá ler do armazenamento de objetos. As tarefas em segundo plano continuam funcionando.';
$string['settings:maxorphanedage'] = 'Idade máxima de objeto órfão';
$string['settings:maxorphanedage_help'] = 'Se definido como zero, não exclui metadados órfãos antigos de objetos. Caso contrário, remove esses registros, já que eles não são mais relevantes. Um objeto órfão é aquele cujo metadado existe na tabela {tool_objectfs_objects} mas o arquivo referenciado não existe mais.';
$string['settings:maxtaggingiterations'] = 'Número máximo de iterações da sincronização ad-hoc de etiquetas de objeto ';
$string['settings:maxtaggingiterations:desc'] = 'O número máximo de vezes que a tarefa ad-hoc de sincronização de etiquetas se recoloca na fila. Para evitar uma repetição infinita acidental.';
$string['settings:maxtaggingperrun'] = 'Máximo de objetos por execução da sincronização ad-hoc de etiquetas';
$string['settings:maxtaggingperrun:desc'] = 'O número máximo de objetos a sincronizar etiquetas por iteração da tarefa ad-hoc de sincronização.';
$string['settings:maxtaggingtaskstospawn'] = 'Número máximo de tarefas paralelas de migração de etiquetas';
$string['settings:maxtaggingtaskstospawn:desc'] = 'Cada disparo da tarefa agendada trigger_update_object_tags cria esta quantidade de tarefas, menos as que já estão em execução.';
$string['settings:maxtaskruntime'] = 'Tempo máximo de execução da tarefa de transferência';
$string['settings:maxtaskruntime_help'] = 'As tarefas em segundo plano cuidam da transferência de objetos para o armazenamento externo de objetos e de volta. Esta configuração controla o tempo máximo de execução de todas as tarefas de transferência de objetos para processar 1000 arquivos.';
$string['settings:minimumage'] = 'Idade mínima';
$string['settings:minimumage_help'] = 'Idade mínima que um objeto precisa ter no filedir local antes de ser considerado para transferência.';
$string['settings:minorphanedage'] = 'Idade mínima de arquivo órfão do Moodle';
$string['settings:minorphanedage_help'] = 'Idade mínima para que um arquivo órfão do Moodle seja excluído do filedir. Um arquivo órfão do Moodle é aquele que existe em disco mas não é referenciado em mdl_files.';
$string['settings:notconfigured'] = 'Configuração ausente.';
$string['settings:openstack:authurl'] = 'URL da API de autenticação';
$string['settings:openstack:authurl_help'] = 'A URL da API de autenticação';
$string['settings:openstack:container'] = 'Nome do contêiner';
$string['settings:openstack:container_help'] = 'O nome do contêiner que guardará os objetos.';
$string['settings:openstack:header'] = 'Configurações do Openstack Swift Object Storage';
$string['settings:openstack:password'] = 'Senha da conta';
$string['settings:openstack:password_help'] = 'A senha do usuário da conta de armazenamento.';
$string['settings:openstack:projectid'] = 'ID do projeto';
$string['settings:openstack:projectid_help'] = 'O ID do projeto no Openstack';
$string['settings:openstack:region'] = 'Região do Openstack';
$string['settings:openstack:region_help'] = 'A região de disponibilidade do Openstack';
$string['settings:openstack:tenantname'] = 'Nome do tenant';
$string['settings:openstack:tenantname_help'] = 'O nome do tenant no Openstack';
$string['settings:openstack:username'] = 'Nome de usuário';
$string['settings:openstack:username_help'] = 'O nome de usuário da conta de armazenamento.';
$string['settings:overrideobjecttags'] = 'Permitir sobrescrever etiquetas de objeto';
$string['settings:overrideobjecttags:desc'] = 'Permite que o ObjectFS sobrescreva etiquetas de objetos que já existem no armazenamento externo. Se não estiver marcado, o objectfs só define etiquetas quando o valor "environment" do objeto está vazio ou é igual ao definido atualmente.';
$string['settings:permissioncheckpassed'] = 'Verificação de permissões aprovada.';
$string['settings:permissionreadfailure'] = 'Não foi possível ler o arquivo de verificação de permissões do armazenamento de objetos. ';
$string['settings:preferexternal'] = 'Preferir os objetos externos';
$string['settings:preferexternal_help'] = 'Se um arquivo está guardado tanto localmente quanto no armazenamento externo de objetos, lê do externo. Esta configuração serve principalmente para testes e acrescenta custo para verificar a localização.';
$string['settings:presignedcloudfronturl:cloudfront_custom_policy_json'] = 'JSON de \'custom policy\' (opcional)';
$string['settings:presignedcloudfronturl:cloudfront_custom_policy_json_help'] = 'JSON de "custom policy" da distribuição da AWS (avançado!)';
$string['settings:presignedcloudfronturl:cloudfront_key_pair_id'] = 'ID do Key_Pair da AWS';
$string['settings:presignedcloudfronturl:cloudfront_key_pair_id_help'] = 'Isto é gerado pelo usuário \'root\' da conta AWS (junto com o arquivo .pem da chave privada).';
$string['settings:presignedcloudfronturl:cloudfront_pem_found'] = 'O conteúdo da chave privada do Cloudfront (.pem) é válido. OK';
$string['settings:presignedcloudfronturl:cloudfront_pem_not_found'] = 'A chave privada do Cloudfront (.pem) é inválida.';
$string['settings:presignedcloudfronturl:cloudfront_private_key_pem'] = 'Chave PRIVADA .pem';
$string['settings:presignedcloudfronturl:cloudfront_private_key_pem_help'] = '
Chave privada em formato .pem, embutida ou o nome do arquivo com a extensão pem, por exemplo <code>cloudfront.pem</code>, que deve estar em <code>dataroot/objectfs/</code>
<pre>
-----BEGIN RSA PRIVATE KEY-----
S3O3BrpoUCwYTF5Vn9EQhkjsu8s...
-----END RSA PRIVATE KEY-----
</pre>';
$string['settings:presignedcloudfronturl:cloudfront_resource_domain'] = 'DOMÍNIO (incluindo https://)';
$string['settings:presignedcloudfronturl:cloudfront_resource_domain_help'] = 'Informe o nome de domínio do qual os recursos são requisitados no Cloudfront (consulte a distribuição do AWS Cloudfront)';
$string['settings:presignedcloudfronturl:enablepresignedcloudfronturls'] = 'URLs pré-assinadas do Cloudfront';
$string['settings:presignedcloudfronturl:enablepresignedcloudfronturls_help'] = 'Ative as URLs pré-assinadas do Cloudfront configurando um perfil de distribuição do Cloudfront na AWS.';
$string['settings:presignedcloudfronturl:header'] = 'Configurações do Cloudfront (experimental)';
$string['settings:presignedcloudfronturl:warning'] = 'Antes de ativar a URL pré-assinada do Cloudfront, verifique se todos os testes passaram com sucesso: ';
$string['settings:presignedurl:coresupport'] = 'O recurso não é suportado pelo core; você precisa fazer o cherry-pick de: <a href="https://github.com/catalyst/moodle-tool_objectfs#allow-support-for-xsendfile-in-alternative-file-system">suporte a xsendfile</a>';
$string['settings:presignedurl:deletedsuccess'] = 'Arquivos excluídos com sucesso.';
$string['settings:presignedurl:deletefiles'] = 'Excluir os arquivos de teste.';
$string['settings:presignedurl:disallowfileareas'] = 'Áreas de arquivo proibidas de redirecionar para URL pré-assinada';
$string['settings:presignedurl:disallowfileareas_help'] = 'Uma entrada por linha, no formato componente|area_de_arquivo. Arquivos correspondentes nunca serão redirecionados para URLs pré-assinadas.';
$string['settings:presignedurl:enablepresigneds3urls'] = 'URLs pré-assinadas do S3';
$string['settings:presignedurl:enablepresigneds3urls_help'] = 'Ative as URLs pré-assinadas do S3 para requisitar o conteúdo diretamente do armazenamento externo.';
$string['settings:presignedurl:enablepresignedurls'] = 'Ativar URLs pré-assinadas';
$string['settings:presignedurl:enablepresignedurls_help'] = 'Ative as URLs pré-assinadas para requisitar o conteúdo diretamente do armazenamento externo.';
$string['settings:presignedurl:enablepresignedurlschoice'] = 'Método de assinatura';
$string['settings:presignedurl:expirationtime'] = 'Tempo de expiração da URL pré-assinada';
$string['settings:presignedurl:expirationtime_help'] = 'Todas as expirações são herdadas do cabeçalho Expires enviado pelo Moodle. Se nenhum cabeçalho for enviado, a expiração assume o valor desta configuração.';
$string['settings:presignedurl:filetypesclass'] = 'As URLs pré-assinadas não podem ser configuradas; você precisa do backport do MDL-53240';
$string['settings:presignedurl:header'] = 'Configurações das URLs pré-assinadas';
$string['settings:presignedurl:presignedminfilesize'] = 'Tamanho mínimo para URL pré-assinada (bytes)';
$string['settings:presignedurl:presignedminfilesize_help'] = 'Tamanho mínimo de arquivo para ser redirecionado a uma URL pré-assinada.';
$string['settings:presignedurl:presignpublicurls'] = 'Pré-assinar arquivos com cabeçalhos de cache público de longa duração';
$string['settings:presignedurl:presignpublicurls_help'] = 'Por padrão, arquivos com diretivas Cache-Control públicas e que sejam immutable ou tenham max-age de 30 dias ou mais não são redirecionados a URLs pré-assinadas.';
$string['settings:presignedurl:proxyrangerequests'] = 'Requisições de faixa por proxy';
$string['settings:presignedurl:proxyrangerequests_help'] = 'As URLs pré-assinadas não precisam estar ativadas. O método de assinatura do S3 será usado para este recurso.';
$string['settings:presignedurl:testrangeerror'] = 'O teste de requisição de faixa falhou';
$string['settings:presignedurl:testrangeok'] = 'Requisição de faixa testada com sucesso.';
$string['settings:presignedurl:warning'] = 'Antes de ativar a URL pré-assinada, verifique se todos os testes passaram com sucesso: ';
$string['settings:presignedurl:whitelist'] = 'Lista de permissões da URL pré-assinada.';
$string['settings:presignedurl:whitelist_help'] = 'Somente as extensões de arquivo na lista de permissões serão redirecionadas a URL pré-assinada.';
$string['settings:presignedurl:xsendfilefile'] = 'Faça o backport do MDL-68342 para aproveitar esta configuração.';
$string['settings:relyonorphancleanup'] = 'Excluir o arquivo externo na limpeza de órfãos';
$string['settings:sizethreshold'] = 'Limite mínimo de tamanho (bytes)';
$string['settings:sizethreshold_help'] = 'Limite mínimo de tamanho para transferir objetos ao armazenamento externo de objetos. Objetos acima deste tamanho serão transferidos.';
$string['settings:tagging:help'] = 'A etiquetagem de objetos permite anexar metadados extras aos objetos no armazenamento externo. Leia o TAGGING.md no repositório do plugin no GitHub para a configuração detalhada e as considerações. Atualmente isso só é suportado pelo cliente externo S3.';
$string['settings:taggingenabled'] = 'Etiquetagem ativada';
$string['settings:taggingenvironment'] = 'Ambiente de etiquetagem';
$string['settings:taggingenvironment:desc'] = 'O valor da etiqueta \'environment\'. Usado para distinguir a origem dos objetos quando vários ambientes compartilham um único bucket.';
$string['settings:taggingheader'] = 'Configurações de etiquetagem';
$string['settings:taggingmigrationstatus'] = 'Progresso da migração ad-hoc de etiquetas';
$string['settings:taggingstatus'] = 'Situação da etiquetagem';
$string['settings:taggingstatuscounts'] = 'Panorama da situação de sincronização das etiquetas';
$string['settings:tagsources'] = 'Fontes de etiqueta';
$string['settings:testingdescr'] = 'Esta configuração serve principalmente para testes e acrescenta custo para verificar a localização.';
$string['settings:tokenexpirywarnperiod'] = 'Período de aviso de expiração do token';
$string['settings:useproxy'] = 'Usar proxy';
$string['settings:useproxy_help'] = 'O Objectfs pode usar o proxy configurado para alcançar o armazenamento externo.';
$string['settings:writefailure'] = 'Não foi possível gravar o arquivo de verificação de permissões no armazenamento de objetos. ';
$string['status:failing'] = 'Faildelay {$a}';
$string['status:running'] = 'Em execução';
$string['status:waiting'] = 'Aguardando';
$string['table:iteration'] = 'Número da iteração';
$string['table:objectcount'] = 'Contagem de objetos';
$string['table:status'] = 'Situação';
$string['table:tagsource'] = 'Fonte da etiqueta';
$string['table:tagsourcemeaning'] = 'Descrição';
$string['table:taskid'] = 'ID da tarefa';
$string['tagging:migration:help'] = 'Rode a tarefa agendada <code>trigger_update_object_tags</code> pela interface ou pela CLI para iniciar uma tarefa de migração.';
$string['tagging:migration:invaliditerations'] = 'Número de iteração ou contagem de iterações inválido';
$string['tagging:migration:limitreached'] = 'A iteração atual {$a} é >= o número máximo de iterações. Verifique se isso é esperado e você precisa aumentar o limite, ou se há um problema de sincronização das etiquetas causando um laço infinito';
$string['tagging:migration:nothingrunning'] = 'Nenhuma tarefa ad-hoc de migração de etiquetas está em execução neste momento';
$string['tagging:migration:notsupported'] = 'Etiquetagem não ativada ou não suportada pelo sistema de arquivos. Não é possível executar a tarefa de migração de etiquetas';
$string['tagsource:environment'] = 'Ambiente definido pela configuração "taggingenvironment", atualmente: "{$a}".';
$string['tagsource:environment:notset'] = 'Ambiente definido pela configuração "taggingenvironment", que não está definida agora: os objetos ficam sem a etiqueta de ambiente.';
$string['tagsource:environment:toolong'] = 'O valor definido em objectfs_environment_name é longo demais. Precisa ter menos de 128 caracteres';
$string['tagsource:location'] = 'Localização do arquivo, "orphan" ou "active".';
$string['tagsyncstatus:error'] = 'Com erro';
$string['tagsyncstatus:needssync'] = 'Aguardando sincronização';
$string['tagsyncstatus:notrequired'] = 'Não necessário / sincronizado';
$string['task:reconcilefiledir'] = 'Reconciliar o filedir';
$string['task:triggerupdateobjecttags'] = 'Enfileirar tarefa ad-hoc para atualizar as etiquetas dos objetos';
$string['total_deleted_dirs'] = 'Número total de diretórios excluídos: ';
