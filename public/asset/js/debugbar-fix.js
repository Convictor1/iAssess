// Debug Bar Fix - Prevents parentNode null error
document.addEventListener('DOMContentLoaded', function() {
    // Override the problematic debug bar initialization
    if (typeof ciDebugBar !== 'undefined' && ciDebugBar.init) {
        const originalInit = ciDebugBar.init;
        ciDebugBar.init = function() {
            try {
                // Add safety check for parentNode access
                const historyLoad = this.toolbar.getElementsByClassName("ci-history-load");
                if (historyLoad.length) {
                    const btn = this.toolbar.querySelector(
                        'button[data-time="' + localStorage.getItem("debugbar-time-new") + '"]'
                    );
                    if (btn && btn.parentNode && btn.parentNode.parentNode) {
                        ciDebugBar.addClass(btn.parentNode.parentNode, "current");
                    }
                }
                
                // Call original init
                return originalInit.call(this);
            } catch (error) {
                console.warn('Debug bar initialization error:', error);
                // Continue with basic initialization
                return originalInit.call(this);
            }
        };
    }
});
