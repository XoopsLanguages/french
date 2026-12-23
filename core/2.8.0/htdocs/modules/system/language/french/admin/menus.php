<?php
/**
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    en
 * _CHARSET     UTF-8
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//2.7.0

// Navigation
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Gestionnaire de menus');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Retour à la liste des menus');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Vue par catégorie');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Astuces :</strong><ul><li>Utilisez des constantes de langue (par ex. MENUS_HOME) comme titres afin qu\'ils puissent être traduits.</li><li>Créez un fichier menus.php personnalisé dans votre dossier de langue pour remplacer les valeurs des constantes.</li><li>Faites glisser les éléments pour les réorganiser. L\'imbrication est prise en charge jusqu\'à 3 niveaux.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Actif');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Activé');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Désactivé');
define('_AM_SYSTEM_MENUS_SAVED', 'Enregistré avec succès');
define('_AM_SYSTEM_MENUS_DELETED', 'Supprimé avec succès');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Ordre enregistré');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Lister les catégories');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Lister les éléments');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Ajouter une catégorie');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Modifier la catégorie');
define('_AM_SYSTEM_MENUS_DELCAT', 'Supprimer la catégorie');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Titre de la catégorie');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Un nom de constante de langue (par ex. MENUS_HOME) peut être utilisé ici afin que le libellé soit traduisible.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Préfixe (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Balisage facultatif affiché avant le titre de la catégorie, par exemple une icône Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Suffixe (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Balisage facultatif affiché après le titre de la catégorie.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Lien de la catégorie elle-même, par exemple « index.php » ou une URL absolue.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Cible du lien');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Position');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Voulez-vous vraiment supprimer la catégorie « %s » et tous ses éléments ?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Ajouter un élément');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Modifier l\'élément');
define('_AM_SYSTEM_MENUS_DELITEM', 'Supprimer l\'élément');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Titre de l\'élément');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Un nom de constante de langue peut être utilisé ici afin que le libellé soit traduisible.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Préfixe (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Balisage facultatif affiché avant le titre de l\'élément, par exemple une icône Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Suffixe (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Balisage facultatif affiché après le titre de l\'élément. Prend en charge l\'espace réservé <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Cible du lien');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Position');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Élément parent');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Catégorie');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Voulez-vous vraiment supprimer l\'élément « %s » et ses sous-éléments ?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Même fenêtre');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Nouvelle fenêtre');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Groupes pouvant voir cette catégorie');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Les utilisateurs doivent avoir accès à la catégorie pour que l\'un de ses éléments devienne visible.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Groupes pouvant voir cet élément');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Les permissions de l\'élément sont vérifiées après celle de la catégorie parente.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Les modifications du menu ont été enregistrées, mais les permissions des groupes n\'ont pas pu l\'être. Vérifiez quels groupes ont accès.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Catégorie introuvable');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Impossible de supprimer une catégorie protégée');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Activation impossible : la catégorie est inactive');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Élément introuvable');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Impossible de supprimer un élément protégé');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Élément parent sélectionné non valide');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Impossible de définir le parent : cela créerait une référence circulaire');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Profondeur d\'imbrication maximale (3 niveaux) dépassée');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Activation impossible : l\'élément parent est inactif');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Il n\'y a aucun élément de sous-menu dans cette catégorie.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Activez cet élément avant de le modifier');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Activez cet élément avant de le supprimer');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
