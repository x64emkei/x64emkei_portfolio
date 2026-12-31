<?php
/**
 * Shared Windows 10-Style Boot / Loading Screen Overlay
 * Supports dedicated 'portfolio' and 'journal' variants with independent
 * sessionStorage boot keys so entering the Journal transitions smoothly
 * into its editorial layout without repeating on internal navigation.
 */
$loaderVariant = (($loaderVariant ?? 'portfolio') === 'journal') ? 'journal' : 'portfolio';
$bootStorageKey = $loaderVariant === 'journal' ? 'x64emkei_journal_booted' : 'x64emkei_booted';
$loaderAriaLabel = $loaderVariant === 'journal' ? 'Loading x64emkei Journal' : 'Loading x64emkei';
?>
<div class="win10-loader <?= $loaderVariant === 'journal' ? 'win10-loader--journal' : '' ?>"
     id="win10Loader"
     data-boot-key="<?= e($bootStorageKey) ?>"
     data-boot-variant="<?= e($loaderVariant) ?>"
     role="status"
     aria-live="polite"
     aria-label="<?= e($loaderAriaLabel) ?>">
    <?php if ($loaderVariant === 'journal'): ?>
        <div class="win10-loader-journal-lockup">
            <div class="win10-loader-journal-kicker">
                <span class="win10-loader-mark" aria-hidden="true"></span>
                <span>x64emkei</span>
            </div>
            <div class="win10-loader-journal-title">Journal</div>
            <div class="win10-loader-journal-rule" aria-hidden="true"></div>
            <div class="win10-loader-journal-sub">Personal &amp; Technical Publication</div>
        </div>
    <?php else: ?>
        <div class="win10-loader-top">
            <span class="win10-loader-mark" aria-hidden="true"></span>
            <span class="win10-loader-brand">x64emkei</span>
        </div>
    <?php endif; ?>
    <div class="win10-loader-bottom" aria-hidden="true">
        <div class="win10-spinner">
            <span class="win10-dot"></span>
            <span class="win10-dot"></span>
            <span class="win10-dot"></span>
            <span class="win10-dot"></span>
            <span class="win10-dot"></span>
        </div>
    </div>
</div>
<script>
(function(){try{if(sessionStorage.getItem(<?= json_encode($bootStorageKey) ?>)==='1'){var el=document.getElementById('win10Loader');if(el){el.hidden=true;el.style.display='none';el.setAttribute('aria-hidden','true');}}}catch(e){}})();
</script>
<noscript><style>.win10-loader{display:none!important;}</style></noscript>
