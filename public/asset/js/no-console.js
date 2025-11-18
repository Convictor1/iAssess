// Disable noisy console output in production. Warnings and errors are retained.
// Toggle by setting window.DEBUG_LOGS = true in the browser console if needed.
(function () {
    try {
        if (typeof window !== 'undefined') {
            var debugEnabled = !!window.DEBUG_LOGS;
            if (!debugEnabled) {
                var noop = function () {};
                // Preserve warn/error; silence log/info/debug/trace
                window.console = Object.assign({}, window.console || {}, {
                    log: noop,
                    info: noop,
                    debug: noop,
                    trace: noop
                });
            }
        }
    } catch (_) { /* ignore */ }
})();







