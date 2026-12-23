<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s a été mis à jour afin qu\'Apache 2.4 en refuse l\'accès comme le fait Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s n\'a pas pu être écrit. Il utilise encore la syntaxe d\'Apache 2.2, à laquelle Apache 2.4 répond par une erreur serveur au lieu de refuser l\'accès. Remplacez-le par xoops_data/.htaccess de cette version.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Impossible de supprimer la ressource obsolète %s. Supprimez-la manuellement ou corrigez les permissions de son répertoire, puis réessayez.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Impossible d\'inspecter %s. Vérifiez les permissions des fichiers et des répertoires, puis réessayez.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Archiver les fichiers Bootstrap inutilisés des thèmes');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Nettoyage facultatif pour xBootstrap5 et xSwatch5. Ne le choisissez que si vos templates et vos pages personnalisées ne chargent plus Bootstrap depuis les dossiers de leur thème. Les fichiers d\'origine reconnus seront déplacés dans un dossier de récupération sous xoops_data. Cliquez sur Continuer pour les conserver en place.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Dossier de récupération : %s. Pour restaurer un fichier archivé, recopiez-le dans le chemin de thème correspondant.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Impossible d\'archiver %s en toute sécurité. Vérifiez que xoops_data et le répertoire du thème sont accessibles en écriture et prennent en charge les liens physiques sur le même système de fichiers.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Le nettoyage de %s n\'a pas pu être terminé. Examinez l\'élément conservé dans %s avant de le restaurer manuellement.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Impossible de lire les index de %1$s depuis information_schema ; l\'index servant à supprimer les jetons de connexion expirés n\'a donc pu être ni vérifié ni ajouté. Consultez le journal d\'erreurs de la base de données et vérifiez que l\'utilisateur de la base dispose des privilèges sur cette table, puis réessayez ; la mise à niveau ne peut pas se terminer tant que les index ne sont pas lisibles, même si vous ajoutez vous-même l\'index (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Impossible d\'ajouter à %1$s l\'index servant à supprimer les jetons de connexion expirés. Ajoutez-le vous-même et réessayez : %2$s');
