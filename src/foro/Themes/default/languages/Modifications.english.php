<?php
// Version: 2.0; Modifications

//	MOD Anonymize Links - Translation by Karl Benson
$txt['anonymizer'] = 'Enable Anonymizer';
$txt['anonymizer_desc'] = 'Uncheck to disable the mod completely';
$txt['anonymizer_setup'] = 'Anonymizer Setup';
$txt['anonymizer_setup_desc'] = 'Choose what to Anonymize';
$txt['anonymizer_setup_opti'][0] = 'ALL Links';
$txt['anonymizer_setup_opti'][1] = 'ALL Links (Except [noanon] bbcoded links)';
$txt['anonymizer_setup_opti'][2] = 'ONLY [anon] bbcoded links';
$txt['anonymizer_setup_opti'][3] = 'ONLY links on the Inclusions List';
$txt['anonymizer_site'] = 'Anonymizer Site';
$txt['anonymizer_site_desc'] = 'Choose the anonymizer to use';
$txt['anonymizer_site_opti'][0] = 'Random';
$txt['anonymizer_site_opti'][1] = 'Anonym.to';
$txt['anonymizer_site_opti'][2] = 'Hiderefer.com';
$txt['anonymizer_site_opti'][3] = 'Anonimize.org';
$txt['anonymizer_site_opti'][4] = 'Anoni.info';
$txt['anonymizer_sub'] = 'Anonymize YOUR Base/Subdomain Links';
$txt['anonymizer_sub_desc'] = '(Recommended if you do NOT own the domain)';
$txt['anonymizer_ip'] = 'Anonymize YOUR Servers IP Links';
$txt['anonymizer_ip_desc'] = '(Recommended if you do not own the domain or are on shared/free hosting)';
$txt['anonymizer_exc'] = 'Exclusions [(Sub-)Domains/IPs to NEVER Anonymize]';
$txt['anonymizer_exc_desc'] = 'domain.tld or sub.domain.tld or 123.456.789.0 <b>(ONE per line)</b><br />
The base domain (domain.tld) covers all subdomains aswell<br />
Use www. to only cover the base domain (www.domain.tld)';
$txt['anonymizer_inc'] = 'Inclusions [(Sub-)Domains/IPs to ALWAYS Anonymize]';
$txt['anonymizer_inc_desc'] = 'OVERRIDES Exclusions, Setup and [noanon] BBCode<br />' . $txt['anonymizer_exc_desc'];
?>