// Enable only after the actual Kulcs registered IP + base URL and feed are verified.
window.KULCS_RSS_CONFIG={mode:'disabled',base:'rss/kulcs.php'};
(()=>{if(window.KULCS_RSS_CONFIG.mode!=='live')return;document.querySelectorAll('[data-kulcs-live]').forEach(n=>n.hidden=false);document.querySelectorAll('[data-kulcs-disabled]').forEach(n=>n.hidden=true);})();
