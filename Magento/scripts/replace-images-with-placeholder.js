/**
 * Replace every image on the page with a placeholder of the same size.
 * Useful for screenshots, or on a local site without the media files.
 *
 * Paste this script into the browser console. Reload the page to undo it.
 */
document.querySelectorAll('img').forEach(function (img) {
    var width = img.width || img.naturalWidth || 300;
    var height = img.height || img.naturalHeight || 200;

    // Without this the browser may keep showing the original image
    img.removeAttribute('srcset');
    if (img.parentElement && img.parentElement.tagName === 'PICTURE') {
        img.parentElement.querySelectorAll('source').forEach(function (source) {
            source.remove();
        });
    }

    img.src = 'https://placehold.co/' + width + 'x' + height + '/png?text=Image';
});
