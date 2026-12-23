<?php
/**
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * _LANGCODE    fr
 * _CHARSET     UTF-8
 */
define('_AM_SYSTEM_MAINTENANCE_NAV_MANAGER', 'Entretien');
define('_AM_SYSTEM_MAINTENANCE_NAV_LIST', 'Toute la maintenance');
define('_AM_SYSTEM_MAINTENANCE_NAV_DUMP', 'Sauvegarde');
define('_AM_SYSTEM_MAINTENANCE_SESSION', 'Vider la table des sessions');
define('_AM_SYSTEM_MAINTENANCE_SESSION_OK', 'Maintenance des sessions : OK');
define('_AM_SYSTEM_MAINTENANCE_SESSION_NOTOK', 'Maintenance des sessions : Erreur');
define('_AM_SYSTEM_MAINTENANCE_AVATAR', 'Supprimer les avatars personnalisés inutilisés');
define('_AM_SYSTEM_MAINTENANCE_CACHE', 'Nettoyer le dossier de cache');
define('_AM_SYSTEM_MAINTENANCE_CACHE_OK', 'Maintenance du cache : OK');
define('_AM_SYSTEM_MAINTENANCE_CACHE_NOTOK', 'Maintenance du cache : Erreur');
define('_AM_SYSTEM_MAINTENANCE_TABLES', 'Maintenance des tables');
define('_AM_SYSTEM_MAINTENANCE_TABLES_OK', 'Maintenance des tables : OK');
define('_AM_SYSTEM_MAINTENANCE_TABLES_NOTOK', 'Maintenance des tables : Erreur');
define('_AM_SYSTEM_MAINTENANCE_QUERY_DESC', 'Optimisez, vérifiez, réparez et analysez vos tables');
define('_AM_SYSTEM_MAINTENANCE_QUERY_OK', 'Maintenance de la base de données : OK');
define('_AM_SYSTEM_MAINTENANCE_QUERY_NOTOK', 'Maintenance de la base de données : Erreur');
define('_AM_SYSTEM_MAINTENANCE_TABLES_DESC', 'ANALYZE TABLE analyse et stocke la distribution des clés pour une table. Pendant l\'analyse, la table est verrouillée en lecture.<br>
CHECK TABLE vérifie une ou plusieurs tables pour détecter des erreurs.<br>
OPTIMIZE TABLE pour récupérer l\'espace inutilisé et défragmenter le fichier de données.<br>
REPAIR TABLE répare une table éventuellement corrompue.');
define('_AM_SYSTEM_MAINTENANCE_RESULT', 'Résultat');
define('_AM_SYSTEM_MAINTENANCE_RESULT_NO_RESULT', 'Aucun résultat');
define('_AM_SYSTEM_MAINTENANCE_RESULT_CACHE', 'Tâche de nettoyage du cache');
define('_AM_SYSTEM_MAINTENANCE_RESULT_SESSION', 'Tâche de nettoyage de la table des sessions');
define('_AM_SYSTEM_MAINTENANCE_RESULT_QUERY', 'Tâche de base de données');
define('_AM_SYSTEM_MAINTENANCE_RESULT_AVATAR', 'Tâche de purge des avatars inutilisés');
define('_AM_SYSTEM_MAINTENANCE_ERROR_MAINTENANCE', 'Pas de choix pour la maintenance');
define('_AM_SYSTEM_MAINTENANCE_TABLES1', 'Tableaux');
define('_AM_SYSTEM_MAINTENANCE_TABLES_OPTIMIZE', 'Optimiser');
define('_AM_SYSTEM_MAINTENANCE_TABLES_CHECK', 'Vérifier');
define('_AM_SYSTEM_MAINTENANCE_TABLES_REPAIR', 'Réparer');
define('_AM_SYSTEM_MAINTENANCE_TABLES_ANALYZE', 'Analyser');
define('_AM_SYSTEM_MAINTENANCE_DUMP', 'Sauvegarde');
define('_AM_SYSTEM_MAINTENANCE_DUMP_TABLES_OR_MODULES', 'Sélectionner les tables ou les modules');
define('_AM_SYSTEM_MAINTENANCE_DUMP_DROP', "Ajouter la commande DROP TABLE IF EXISTS 'tables' dans le dump");
define('_AM_SYSTEM_MAINTENANCE_DUMP_OU', 'OR');
define('_AM_SYSTEM_MAINTENANCE_DUMP_ET', 'AND');
define('_AM_SYSTEM_MAINTENANCE_DUMP_ERROR_TABLES_OR_MODULES', 'Vous devez sélectionner les tables ou les modules');
define('_AM_SYSTEM_MAINTENANCE_DUMP_NO_TABLES', 'Pas de tables');
define('_AM_SYSTEM_MAINTENANCE_DUMP_TABLES', 'Tableaux');
define('_AM_SYSTEM_MAINTENANCE_DUMP_STRUCTURES', 'Structures');
define('_AM_SYSTEM_MAINTENANCE_DUMP_NB_RECORDS', 'Nombre d\'enregistrements');
define('_AM_SYSTEM_MAINTENANCE_DUMP_FILE_CREATED', 'Fichier créé');
define('_AM_SYSTEM_MAINTENANCE_DUMP_RESULT', 'Résultat');
define('_AM_SYSTEM_MAINTENANCE_TIPS', '<ul>
<li>Vous pouvez effectuer une maintenance simple de votre installation XOOPS : vider votre cache et la table de session, et effectuer la maintenance de vos tables</li>
</ul>');

//2.7.1 backfilled translations
define('_AM_SYSTEM_MAINTENANCE_DUMP_AND', 'AND');
define('_AM_SYSTEM_MAINTENANCE_DUMP_OR', 'OR');

//2.7.1 backfilled translations
define('_AM_SYSTEM_MAINTENANCE_CHOICE3', 'Réparer la ou les tables');
define('_AM_SYSTEM_MAINTENANCE_CHOICE2', 'Vérifier la ou les tables');
define('_AM_SYSTEM_MAINTENANCE_CHOICE4', 'Analyser la ou les tables');
define('_AM_SYSTEM_MAINTENANCE_DUMP_RECORDS', 'enregistrement(s)');
define('_AM_SYSTEM_MAINTENANCE_CHOICE1', 'Optimiser la ou les tables');

// ---- scaffolded for [french] from english/htdocs/modules/system/language/english/admin/maintenance.php ----
define('_AM_SYSTEM_MAINTENANCE_DUMP_DIR_UNSAFE', 'Le répertoire de sauvegarde n\'a pas pu être créé ou protégé ; aucune sauvegarde n\'a donc été écrite.');
define('_AM_SYSTEM_MAINTENANCE_DUMP_CHMOD_FAILED', 'La sauvegarde a été écrite, mais ses permissions n\'ont pas pu être restreintes au propriétaire (0600). Vérifiez le fichier avant de le laisser sur le serveur.');
