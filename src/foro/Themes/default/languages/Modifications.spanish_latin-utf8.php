<?php
// Version: 2.0; Modifications


//	MOD Anonymize Links
$txt['anonymizer'] = 'Activar Anonymizer';
$txt['anonymizer_desc'] = 'Desmarcar para apagar el mod por completo';
$txt['anonymizer_setup'] = 'Configuraci&oacute;n de Anonymizer';
$txt['anonymizer_setup_desc'] = 'Escoje que quieres anonimizar';
$txt['anonymizer_setup'][0] = 'Todos los Links';
$txt['anonymizer_setup'][1] = 'Todos los links (Excepto los links con el bbc [noanon])';
$txt['anonymizer_setup'][2] = 'Solamente los links con el bbc [anon]';
$txt['anonymizer_setup'][3] = 'Solamente los links de la Lista de Inclusi&oacute;n';
$txt['anonymizer_site'] = 'Sitio Anonymizer';
$txt['anonymizer_site_desc'] = 'Escoje el sitio a utlizar';
$txt['anonymizer_site'][0] = 'Al azar';
$txt['anonymizer_site'][1] = 'Anonym.to';
$txt['anonymizer_site'][2] = 'Hiderefer.com';
$txt['anonymizer_site'][3] = 'Anonimize.org';
$txt['anonymizer_site'][4] = 'Anoni.info';
$txt['anonymizer_site_opti'][5] = 'SMFSIMPLE Redirect';
$txt['anonymizer_sub'] = 'Anonimizar TUS links de subdominio';
$txt['anonymizer_sub_desc'] = '(Recomendado si tu NO eres el due&ntilde;o del dominio)';
$txt['anonymizer_ip'] = 'Anonimizar TUS links de la IP del servidor';
$txt['anonymizer_ip_desc'] = '(Recomendado si tu NO eres el due&ntilde;o del dominio o est&aacute;s en un plan de hosting gratuito)';
$txt['anonymizer_exc'] = 'Exclusiones [(Sub-)Dominios/IPs que NUNCA se anonimizar&aacute;n]';
$txt['anonymizer_exc_desc'] = 'domain.tld o sub.domain.tld o 123.456.789.0 <b>(UN dominio por linea)</b><br />
Si usas (domain.tld) incluye todos los subdominios<br />
Pero si usas (www.domain.tld) solo cubre el dominio base';
$txt['anonymizer_inc'] = 'Inclusiones [(Sub-)Dominios/IPs que SIEMPRE se anonimizar&aacute;n]';
$txt['anonymizer_inc_desc'] = 'IGNORA Exclusiones, Configuraciones y el BBCode [noanon]<br />' . $txt['anonymizer_exc_desc'];
?>