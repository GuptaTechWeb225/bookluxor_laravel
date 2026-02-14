"use strict";

document.addEventListener('DOMContentLoaded', function () {
    const offcanvasEl = document.getElementById('offcanvasSetupGuide');

    if (offcanvasEl && offcanvasEl.getAttribute('data-status') === 'show') {
        const bsOffcanvas = new bootstrap.Offcanvas(offcanvasEl);
        setTimeout(() => {
            bsOffcanvas.show();
        }, 500)
    }
});

var audio = document.getElementById("myAudio");
function playAudio() {
    audio.play();
}

