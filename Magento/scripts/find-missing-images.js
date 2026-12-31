/**
 * List the images on the page that do not load, such as 404 images.
 * Only images from the same domain are checked.
 *
 * Paste this script into the browser console and wait for the result.
 */
(async function () {
    var urls = Array.from(document.images)
        .map(function (img) {
            return img.src;
        })
        .filter(function (url) {
            return url.startsWith(window.location.origin + '/');
        });

    // Check each address only once
    urls = Array.from(new Set(urls));

    var results = await Promise.all(urls.map(async function (url) {
        try {
            var response = await fetch(url, { method: 'HEAD' });
            return response.ok ? null : url;
        } catch (error) {
            return url;
        }
    }));

    var missing = results.filter(Boolean);

    console.log('Checked ' + urls.length + ' images, ' + missing.length + ' missing.');
    if (missing.length) {
        console.log(missing.join('\n'));
    }
})();
