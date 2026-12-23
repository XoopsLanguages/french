<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'Prise en charge de la bibliothèque GD : ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Version de la bibliothèque GD : ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Désactivée</span> (Aucune vignette disponible)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Activée</span> (Vignettes disponibles)');
$define('_CO_MTOOLS_IMAGEINFO', 'État du serveur');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Taille POST maximale autorisée (directive post_max_size dans php.ini) : ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Taille maximale de téléversement autorisée (directive upload_max_filesize dans php.ini) : ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Limite de mémoire (directive memory_limit dans php.ini) : ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Version des métadonnées de Downloads :</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>DÉSACTIVÉ</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>ACTIVÉ</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Chemin serveur vers la racine de XOOPS : ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'État des téléversements sur le serveur : ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Informations issues du fichier ini de PHP :</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Remarque. Le chemin de téléversement *DOIT* contenir le chemin serveur complet de votre dossier de téléversement.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Imprimer</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Créer un PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Échec de la mise à jour - impossible de renommer le champ \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Échec de la mise à jour - impossible d\'ajouter les nouveaux champs');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Échec de la mise à jour - impossible de renommer la table \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Impossible de créer la colonne dans la base de données : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Ce module nécessite XOOPS %s+ (%s installé)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Ce module nécessite PHP version %s+ (%s installée)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Impossible de supprimer les mots-clés du module Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Les dossiers de téléversement ont été supprimés');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Impossible de supprimer le répertoire %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Impossible de supprimer %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Impossible de charger le greffon');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Retour à l\'administration de ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Vue d\'ensemble');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Avertissement');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licence');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Assistance');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Générer des données de test');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Nombre d\'enregistrements');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Langue');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Graine (facultatif)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Ajouter');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Remplacer');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'aucun générateur de texte pour cette langue');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Options de génération non valides.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Formulaire non valide ou expiré. Ouvrez à nouveau le formulaire.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Remplacer supprime toutes les lignes existantes de ces tables.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Ces écritures ne peuvent pas être annulées.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Confirmer le remplacement');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d lignes générées avec la graine %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Aucune ligne n\'a été modifiée. Impossible de copier les fichiers d\'exemple vers %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Comparez ces écritures de fichiers effectuées avec votre sauvegarde antérieure à l\'importation et restaurez-les si nécessaire : %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Jeu de données');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'lignes');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importer les données d\'exemple');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Exporter les tables en YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Les exportations sont enregistrées dans un dossier public du module et ne doivent contenir que des données d\'exemple.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Libellé de l\'exportation (facultatif)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Supprimer ce jeu de données');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Formulaire non valide ou expiré. Ouvrez à nouveau le formulaire.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Seule une exportation locale peut être supprimée.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Supprimer %s et ses fichiers téléversés ?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importer %s ? Cela supprime TOUTES les données actuelles du module. Les modifications MyISAM ne peuvent pas être annulées.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'L\'exemple utilise la version %s du module. La version installée est la %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Ce jeu ne contient aucun fichier téléversé. Des fichiers référencés peuvent manquer.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Confirmer');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Jeu de données supprimé.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Réessayer la suppression de');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importer les données d\'exemple (supprimera TOUTES les données actuelles)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Êtes-vous sûr de vouloir importer les données d\'exemple ? (TOUTES les données actuelles seront supprimées)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Données d\'exemple importées avec succès');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Les lignes de données d\'exemple ont été importées, mais ces dossiers n\'ont pas pu être copiés (la copie de fichiers exige un webmestre) : %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Exporter les tables en YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tables exportées en YAML avec succès');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Effacer les données d\'exemple');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Les données d\'exemple ont été effacées');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Êtes-vous sûr de vouloir effacer les données d\'exemple ? (TOUTES les données actuelles seront supprimées)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Exporter le schéma de la base en YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Le schéma de la base a été exporté en YAML avec succès');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ERREUR : l\'exportation du schéma de la base en YAML a échoué');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Afficher le bouton des exemples ?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Si oui, le bouton « Ajouter des données d\'exemple » sera visible par l\'administrateur. Il est sur Oui par défaut à la première installation.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Masquer les boutons d\'importation');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Afficher les boutons d\'importation');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'L\'importation des données d\'exemple a échoué');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Confirmer');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Parcourir les articles par ordre alphabétique</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Autre');
$define('_CO_MTOOLS_' . 'ALL', 'Tout');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Droits d\'accès');
$define('_CO_MTOOLS_' . 'ACTION', 'Action');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Droits actifs');
$define('_CO_MTOOLS_' . 'BADMIN', 'Administration des blocs');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Descriptif');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Centre milieu');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Centre gauche');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Centre droit');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Gauche');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Droite');
$define('_CO_MTOOLS_' . 'SIDE', 'Alignement');
$define('_CO_MTOOLS_' . 'TITLE', 'Titre');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Visible');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Visible dans');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Poids');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Autorisations');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Gestion des blocs');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Gestion des blocs et des groupes');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Gérer');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Ajouter un nouveau bloc');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Modifier un bloc');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Cloner un bloc');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Groupes d\'administration');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Durée du cache');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Gestion des blocs');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Mise à jour réussie');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Gestion des modèles');
$define('_CO_MTOOLS_' . 'GENERATE', 'Générer');
$define('_CO_MTOOLS_' . 'FILENAME', 'Nom du fichier');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrer');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Le dossier "%s" existe');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Le dossier "%s" n\'existe pas. Créez le dossier indiqué avec CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Afficher le bouton des outils de développement ?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Si oui, l\'onglet « Migrer » et les autres outils de développement seront visibles par l\'administrateur.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Commentaires');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Base de données migrée vers le schéma actuel.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Attention ! Ceci est réservé aux développeurs. Confirmez l\'écriture du fichier de schéma à partir de la base de données actuelle.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Fichier du schéma actuel écrit');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Nouvelle version : ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Disponible</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Non disponible</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Devrait avoir l\'autorisation ( %d ), mais a ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Créer le dossier');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Définir l\'autorisation');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Le répertoire a été créé');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Impossible de créer le répertoire');
$define('_CO_MTOOLS_' . 'PERMSET', 'L\'autorisation a été définie');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Impossible de définir l\'autorisation');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Le fichier a été copié');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Impossible de copier le fichier');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Configuration des images EXTERNES');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Largeur d\'affichage de l\'image');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Largeur d\'affichage de l\'image');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Hauteur d\'affichage de l\'image');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Hauteur d\'affichage de l\'image');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Configuration des images EXTERNES ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Chemin de téléversement des images');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Chemin où téléverser les images');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Taille du fichier image (en octets)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Taille maximale du fichier image (en octets)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Statistiques du module');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Catégories :');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Articles');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Hors ligne');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Publiés');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Rejetés');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Soumis');

$define('_CO_MTOOLS_ERROR403', 'Vous n\'êtes pas autorisé à consulter cette page !');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Nombre de caractères auquel tronquer le champ de texte long');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Définissez le nombre maximal de caractères auquel tronquer les champs de texte long');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Êtes-vous sûr de vouloir supprimer ce bloc ?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Cloner');
$define('_CO_MTOOLS_CLONE_DSC', 'Cloner un module n\'a jamais été aussi simple ! Saisissez le nom souhaité et cliquez sur le bouton d\'envoi !');
$define('_CO_MTOOLS_CLONE_TITLE', 'Cloner %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Choisissez un nom pour le nouveau module');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'N\'utilisez pas de caractères spéciaux ! <br>Ne choisissez pas un nom de répertoire de module ou de table de base de données déjà existant !');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ERREUR : nom de module non valide, veuillez en essayer un autre !');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ERREUR : ce nom de module est déjà pris, veuillez en essayer un autre !');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Félicitations ! %s a été créé avec succès !<br>Vous voudrez peut-être modifier les fichiers de langue.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Attention, la création du logo du nouveau module a échoué. Pensez à modifier assets/images/logo_module.png manuellement !');
$define('_CO_MTOOLS_CLONE_FAIL', 'Désolé, la création du nouveau clone a échoué. Vous devrez peut-être accorder temporairement les droits d\'écriture (CHMOD 777) au dossier \'modules\', puis réessayer.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Générer le balisage Schema au format JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Balisez votre module avec des données structurées pour aider les moteurs de recherche à mieux comprendre le contenu de votre page Web');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Dépôt introuvable : ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Version publiée introuvable : ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Impossible de renommer le dossier de téléversement, veuillez le renommer manuellement');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS n\'est pas installé dans /class/libraries/vendor/tecnickcom/tcpdf/ <br> Veuillez lire /docs/readme.txt ou cliquer sur l\'onglet Aide pour savoir comment l\'obtenir !');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'L\'exportation a échoué et rien n\'a été exporté : %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'L\'exportation du schéma de la base de données n\'est pas disponible.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Les autorisations du bloc n\'ont pas pu être enregistrées, et les autorisations précédentes n\'ont pas pu être restaurées. Vérifiez les autorisations du bloc.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Les autorisations du bloc n\'ont pas pu être enregistrées ; les autorisations précédentes ont été conservées.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Tables validées : %s. Écritures de fichiers effectuées : %s. Réessayez de copier les dossiers en échec, ou restaurez les données et les fichiers indiqués à partir de votre sauvegarde antérieure à l\'importation. Supprimez les fichiers nouvellement créés.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Le module n\'a pas de fichier d\'exemple d\'autorisations ; ses autorisations sont restées inchangées.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Lignes d\'autorisation non valides ignorées : %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Les tables ont été modifiées sans transaction, parce que %s : un échec n\'aurait pas pu être annulé.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Le fichier d\'exemple d\'autorisations contient des droits de plusieurs modules, il a donc été ignoré ; les autorisations du module sont restées inchangées.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Les clés étrangères référençant %s n\'ont pas pu être lues en totalité. Vérifiez si la suppression de lignes a affecté d\'autres tables.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Le fichier d\'exemple d\'autorisations ne contient aucun droit valide, il a donc été ignoré ; les autorisations du module sont restées inchangées.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Certaines autorisations de blocs ont été enregistrées et d\'autres n\'ont pas pu l\'être ; ces blocs ont conservé leurs autorisations précédentes. Vérifiez les autorisations des blocs.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Le bloc a été supprimé, mais ses autorisations n\'ont pas pu être retirées. Vérifiez les autorisations des blocs.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Un webmestre doit exporter le fichier référencé %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Le nom ou l\'extension de fichier dans %s n\'est pas autorisé. Corrigez la référence avant d\'exporter.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Fichier manquant à l\'emplacement %s. Placez-y le fichier ou supprimez l\'enregistrement qui le référence, puis exportez à nouveau.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Le fichier %s pointe en dehors du dossier de téléversement du module. Placez-le à l\'intérieur de ce dossier.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Le fichier ou le dossier de téléversement de %s est un lien. Utilisez un fichier et un dossier ordinaires.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'La destination d\'exportation de %s n\'est pas sûre. Vérifiez le répertoire d\'exemples et ses liens.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Impossible de créer le dossier d\'exportation pour %s. Vérifiez les autorisations du répertoire et l\'espace disponible.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Impossible de lire ou de copier %s. Vérifiez les autorisations du fichier et l\'espace disponible.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'La somme de contrôle de %s a changé pendant l\'exportation. Attendez la fin des mises à jour de fichiers et réessayez.');
