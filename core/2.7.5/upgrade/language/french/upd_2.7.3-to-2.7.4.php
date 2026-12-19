<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Impossible de lire information_schema pour vérifier la présence de la table user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Impossible de lire information_schema ; la table user_2fa n\'a pas été créée');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Impossible de lire la table config pour vérifier la préférence twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Impossible de lire la table configoption pour vérifier les options de twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Impossible de lire la table config ; la préférence twofactor_mode n\'a pas été insérée');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'La ligne de la préférence twofactor_mode est introuvable après son insertion');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Impossible de lire la table configoption ; les options de twofactor_mode n\'ont pas été insérées');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Impossible de lire la table smiles pour vérifier les émoticônes de SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Les préférences des éditeurs n\'ont pas pu être vérifiées');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Les préférences des éditeurs n\'ont pas été insérées');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Impossible de trouver la préférence %s pour ses options');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'La catégorie de préférences %d est déjà utilisée par une autre catégorie ; les préférences des éditeurs ont besoin de cet ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Impossible d\'obtenir le verrou de migration %s ; relancez la mise à niveau');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Impossible de libérer le verrou de migration %s');
