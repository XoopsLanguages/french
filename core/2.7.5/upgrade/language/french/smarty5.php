<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Préparation à Smarty 5 pour XOOPS');
define('_XOOPS_SMARTY5_BADTOKEN', 'Jeton de sécurité non concordant — la requête a été ignorée. Veuillez relancer l\'analyse et réessayer.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Aucun template n\'a été analysé — le répertoire ou l\'extension n\'était pas valide. Rien n\'a été enregistré ; veuillez corriger et relancer l\'analyse.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Préparation à Smarty 5 — Résultats de l\'analyse');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Règle');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Niveau');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Occurrence');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Fichier');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Nombre de corrections');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Non accessible en écriture — corrigez les permissions du fichier pour permettre la réparation automatique.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Compatible avec les versions futures — peut être corrigé automatiquement (valide sur Smarty 4 et 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Bloquant Smarty 4 — ne sera pas compilé. Déplacez la logique PHP dans le contrôleur du module et transmettez le résultat avec assign(), ou enregistrez un plugin.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Balisage éventuellement littéral (par ex. JS/ASP en ligne) — à vérifier ; non corrigé automatiquement.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Retouche manuelle requise avant Smarty 5 — non corrigé automatiquement.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Résumé de la préparation à Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Fichiers vérifiés');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Bloquants Smarty 4 (à corriger)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Compatibles avec les versions futures (corrigeables automatiquement)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Retouche manuelle (à prévoir pour Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Préparation à Smarty 5 — Réparations appliquées');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Sauvegarde');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Options de nouvelle analyse');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Lancer l\'analyse');
define('_XOOPS_SMARTY5_SCANNER_END', 'Terminer l\'analyse / continuer');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Mode d\'analyse');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (prérequis 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Préparation à Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Les deux (recommandé)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Cochez « Oui » et lancez l\'analyse pour appliquer les corrections automatiques compatibles avec les versions futures (héritage de blocs et date_format). Les templates personnalisés par l\'utilisateur sont d\'abord sauvegardés en *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Lancez l\'analyse de préparation à Smarty 5 avant de poursuivre la mise à niveau.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'La mise à niveau ne peut pas démarrer tant que des templates contiennent des balises incompatibles avec Smarty 4 qui ne seront pas rendues.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Les templates suivants contiennent des balises &lt;{php}&gt; / &lt;{include_php}&gt; supprimées dans Smarty 4 :');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Déplacez la logique PHP dans le contrôleur du module et transmettez le résultat au template avec assign(), ou enregistrez un plugin Smarty. Puis relancez l\'analyse.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Relancer l\'analyse');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Je comprends que les templates listés ci-dessus contiennent des balises incompatibles avec Smarty 4 qui ne seront pas rendues, et je choisis de continuer quand même.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Continuer malgré les bloquants');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Aucun bloquant trouvé — vous pouvez poursuivre la mise à niveau.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Préparer vos templates pour Smarty 5</h3>

<p>XOOPS 2.7.x fonctionne sous <strong>Smarty 4</strong>. Cette analyse de préparation maintient votre site opérationnel sous Smarty 4 aujourd'hui tout en le préparant à un futur moteur Smarty 5, sans mauvaise surprise ultérieure :</p>
<ul>
<li>Les <strong>bloquants</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) sont signalés en rouge — ils doivent être supprimés avant que la mise à niveau puisse démarrer.</li>
<li>Les éléments <strong>compatibles avec les versions futures</strong> (héritage de blocs, <code>date_format</code>) sont corrigés automatiquement sur demande — après sauvegarde, avec un rendu identique sous Smarty 4.</li>
<li>Les éléments à <strong>retoucher manuellement</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, formats de date locaux, modificateurs natifs) sont signalés pour que vous les planifiiez — jamais réécrits en silence.</li>
</ul>
EOT,
);
