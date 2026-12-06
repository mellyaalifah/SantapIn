/**
 * Interaksi kecil Halaman Awal: stiker "Tanpa antre!" bergoyang
 * saat kartu ilustrasi disentuh/diklik.
 */
(function () {
    'use strict';

    var illus = document.querySelector('.illus');
    var sticker = document.querySelector('.sticker');
    if (!illus || !sticker) return;

    illus.addEventListener('click', function () {
        sticker.classList.add('is-wiggle');
        window.setTimeout(function () {
            sticker.classList.remove('is-wiggle');
        }, 350);
    });
})();