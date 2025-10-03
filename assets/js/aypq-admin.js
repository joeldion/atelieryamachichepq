'use strict';

window.onload = function() {
    mediaUpload();
};

/*
 * WP Media uploader
 */
const mediaUpload = () => {

    const uploadBtns = document.querySelectorAll('.media-upload-btn');
    uploadBtns.forEach(btn => {

        const target = btn.dataset.target;
        const mediaImage = document.getElementById(target);
        const mediaPreview = document.getElementById(target + '-preview');
        const mediaRemoveBtn = document.getElementById(target + '-remove');
        let attachment = '';

        btn.addEventListener('click', function(e) {

            e.preventDefault();

            let mediaUploader;
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            
            mediaUploader = wp.media.frames.file_frame = wp.media({
                title: aypq_locals.select_file,
                button: {
                    text: aypq_locals.confirm,
                },
                multiple: false,
            });
            
            mediaUploader.on('select', function() {
                attachment = mediaUploader.state().get('selection').first().toJSON();
                mediaImage.value = attachment.id;
                mediaPreview.style.backgroundImage = 'url(' + attachment.url + ')';
                mediaPreview.classList.add('visible');
                mediaRemoveBtn.classList.add('visible');
            });
            
            mediaUploader.open();

        });

        mediaRemoveBtn.addEventListener('click', function(e) {
            e.preventDefault();
            mediaImage.value = '';
            mediaPreview.style.backgroundImage = 'url()';
            mediaPreview.classList.remove('visible');
            mediaRemoveBtn.classList.remove('visible');
        });

    });

};

(function($) {
    
    // Accordions toggling
    $( '.accordion__toggler' ).click( function(e) {
        e.preventDefault();
        $(this).toggleClass('collapsed');
        $( $(this).data('target') ).slideToggle(500);
    });

})(jQuery);