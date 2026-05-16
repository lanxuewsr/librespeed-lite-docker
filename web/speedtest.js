var singleThreadMode = false;

document.addEventListener('DOMContentLoaded', function() {
    var threadToggle = document.getElementById('threadToggle');
    threadToggle.addEventListener('change', function() {
        singleThreadMode = !this.checked;
    });
});

function getIp(callback) {
    if (singleThreadMode) {
        settings.xhr_dlMultistream = 1;
        settings.xhr_ulMultistream = 1;
    } else {
        settings.xhr_dlMultistream = 6;
        settings.xhr_ulMultistream = 3;
    }
} 