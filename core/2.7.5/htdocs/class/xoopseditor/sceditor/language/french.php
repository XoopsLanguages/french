<?php
/**
 * SCEditor (BBCode) Editor for XOOPS
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              XOOPS Development Team
 * @since               2.7.3
 * @package             xoopseditor
 */
/*
 * Associated with editor_registry.php
 */
define('_XOOPS_EDITOR_SCEDITOR', 'SCEditor (BBCode)');

/*
 * Toolbar command labels and prompts, published to the browser as
 * window.xoopsSCEditorLang by sceditor.php and consumed by js/xoops-bbcode.js
 * (which falls back to English when a key is missing).
 */
define('_XOOPS_EDITOR_SCEDITOR_STRIKE', 'Barré');
define('_XOOPS_EDITOR_SCEDITOR_LEFT', 'Aligner à gauche');
define('_XOOPS_EDITOR_SCEDITOR_CENTER', 'Centrer');
define('_XOOPS_EDITOR_SCEDITOR_RIGHT', 'Aligner à droite');
define('_XOOPS_EDITOR_SCEDITOR_SIZE', 'Taille de police');
define('_XOOPS_EDITOR_SCEDITOR_SIZE_PROMPT', 'Taille (%s) :');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL', 'E-mail');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL_PROMPT', 'Adresse e-mail :');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL', 'URL du site');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL_PROMPT', 'Chemin relatif du site :');
define('_XOOPS_EDITOR_SCEDITOR_QUOTE', 'Citation');
define('_XOOPS_EDITOR_SCEDITOR_CODE', 'Code');
define('_XOOPS_EDITOR_SCEDITOR_LIST', 'Liste à puces');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE', 'Image');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE_PROMPT', 'URL de l\'image :');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE', 'YouTube');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE_PROMPT', 'URL YouTube ou ID de la vidéo :');
define('_XOOPS_EDITOR_SCEDITOR_WIDTH_PROMPT', 'Largeur :');
define('_XOOPS_EDITOR_SCEDITOR_HEIGHT_PROMPT', 'Hauteur :');
define('_XOOPS_EDITOR_SCEDITOR_WIKI', 'Lien wiki');
define('_XOOPS_EDITOR_SCEDITOR_WIKI_PROMPT', 'Page wiki :');

// ---- scaffolded for [french] from english/htdocs/class/xoopseditor/sceditor/language/english.php ----
define('_XOOPS_EDITOR_SCEDITOR_MP3', 'Audio MP3');
define('_XOOPS_EDITOR_SCEDITOR_MP3_PROMPT', 'URL du MP3 (https://.../fichier.mp3) :');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_FAILED', 'L\'image n\'a pas pu être téléversée :');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_TOOBIG', 'L\'image est plus grande que ce que cette catégorie d\'images autorise.');
