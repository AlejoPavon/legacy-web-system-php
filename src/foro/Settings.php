<?php

/**
 * Simple Machines Forum (SMF)
 *
 * @package SMF
 * @author Simple Machines http://www.simplemachines.org
 * @copyright 2011 Simple Machines
 * @license http://www.simplemachines.org/about/smf/license.php BSD
 *
 * @version 2.0
 */

########## Maintenance ##########
# Note: If $maintenance is set to 2, the forum will be unusable!  Change it to 0 to fix it.
$maintenance = 0;		# Set to 1 to enable Maintenance Mode, 2 to make the forum untouchable. (you'll have to make it 0 again manually!)
$mtitle = 'Maintenance Mode';		# Title for the Maintenance Mode message.
$mmessage = 'Okay faithful users...we\'re attempting to restore an older backup of the database...news will be posted once we\'re back!';		# Description of why the forum is in maintenance mode.

########## Forum Info ##########
$mbname = 'WZ Roleplay';		# The name of your forum.
$language = 'spanish_latin-utf8';		# The default language file set for the forum.
$boardurl = 'https://rol.winixzone.com/foro';		# URL to your forum's folder. (without the trailing /!)
$webmaster_email = 'aacwokdjacwdacw@gmail.com';		# Email address to send emails from. (like noreply@yourdomain.com.)
$cookiename = 'SMFCookie800';		# Name of the cookie to set for authentication.

########## Database Info ##########
$db_type = 'mysql';
$db_server = 'localhost:3306:3306';
$db_name = 'winixzone_test';
$db_user = 'root';
$db_passwd = '';
$ssi_db_user = '';
$ssi_db_passwd = '';
$db_prefix = 'smf_';
$db_persist = 0;
$db_error_send = 1;

########## Directories/Files ##########
# Note: These directories do not have to be changed unless you move things.
$boarddir = 'C:\\xampp\\htdocs\\rol.winixzone.com\\foro';		# The absolute path to the forum's folder. (not just '.'!)
$sourcedir = 'C:\\xampp\\htdocs\\rol.winixzone.com\\foro\\Sources';		# Path to the Sources directory.
$cachedir = 'C:\\xampp\\htdocs\\rol.winixzone.com\\foro\\cache';		# Path to the cache directory.

########## Error-Catching ##########
# Note: You shouldn't touch these settings.
$db_last_error = 0;

# Make sure the paths are correct... at least try to fix them.
if (!file_exists($boarddir) && file_exists(dirname(__FILE__) . '/agreement.txt'))
	$boarddir = dirname(__FILE__);
if (!file_exists($sourcedir) && file_exists($boarddir . '/Sources'))
	$sourcedir = $boarddir . '/Sources';
if (!file_exists($cachedir) && file_exists($boarddir . '/cache'))
	$cachedir = $boarddir . '/cache';

$image_proxy_secret = '0975831a663c5515b135';
$image_proxy_maxsize = '5190';
$image_proxy_enabled = '0';
$auth_secret = '439c4ba9ac17d0b1015a0439307a4cd9ce3946eff149110021e4ac608764aa0f';
$db_character_set = 'utf8';
?>