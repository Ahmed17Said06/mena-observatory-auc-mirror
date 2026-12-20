{{--
    Pop-up viewer for videos and photos. Include it once per page.

    Any element with the class "js-media-open" opens it:
      data-embed="<URL>"  plays a video in an iframe (an embed URL, e.g. Aswat::embed_url)
      data-image="<URL>"  shows a photo
      data-title="<text>" names the dialog and the photo for screen readers

    Give the trigger a real href (the video page, the full-size photo) so it
    still works without JavaScript.
--}}
<div id="media-modal" class="media-modal" aria-hidden="true">
    <div class="media-modal__backdrop" data-media-close></div>
    <div class="media-modal__dialog" role="dialog" aria-modal="true" aria-label="{{ tr('Media viewer', 'عارض الوسائط') }}">
        <button type="button" class="media-modal__close" data-media-close aria-label="{{ tr('Close', 'إغلاق') }}">&times;</button>
        <div class="media-modal__frame">
            <iframe class="media-modal__iframe" src="" title=""
                    allow="autoplay; encrypted-media; fullscreen; picture-in-picture"></iframe>
        </div>
        <img class="media-modal__img" src="" alt="">
    </div>
</div>

<style>
    .media-modal { position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 1050; display: none; }
    .media-modal.is-open { display: block; }
    .media-modal__backdrop { position: absolute; top: 0; right: 0; bottom: 0; left: 0; background: rgba(1,16,38,.82); -webkit-backdrop-filter: blur(3px); backdrop-filter: blur(3px); }
    .media-modal__dialog {
        position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%);
        width: min(900px, 92vw);
    }
    .media-modal__frame { position: relative; padding-bottom: 56.25%; height: 0; border-radius: 12px; overflow: hidden; background: #000; box-shadow: 0 20px 60px rgba(0,0,0,.5); }
    /* Drive's player is never shorter than 300px; a 16:9 frame on a phone is, and cut its controls off. */
    .media-modal__frame:has(iframe[src*="drive.google.com"]) { min-height: 300px; }
    .media-modal__frame iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }
    .media-modal__img {
        display: block; max-width: 100%; max-height: 82vh; margin: 0 auto;
        border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,.5);
    }
    .media-modal.is-video .media-modal__img,
    .media-modal.is-image .media-modal__frame { display: none; }
    .media-modal__close {
        position: absolute; top: -42px; inset-inline-end: 0; width: 36px; height: 36px;
        background: transparent; border: none; color: #fff; font-size: 34px; line-height: 1;
        cursor: pointer; opacity: .85; transition: opacity .2s;
    }
    .media-modal__close:hover,
    .media-modal__close:focus-visible { opacity: 1; }
</style>

<script>
    (function () {
        // Bind document-level listeners once and look the modal up at click
        // time, so Livewire re-renders (Aswat's Load More) can't leave us
        // holding stale element references.
        if (window.mediaModalBound) return;
        window.mediaModalBound = true;

        var lastTrigger = null;

        function parts() {
            var modal = document.getElementById('media-modal');
            if (!modal) return null;
            return {
                modal: modal,
                iframe: modal.querySelector('.media-modal__iframe'),
                img: modal.querySelector('.media-modal__img'),
                close: modal.querySelector('.media-modal__close')
            };
        }

        function open(trigger) {
            var p = parts();
            if (!p) return false;
            var embed = trigger.getAttribute('data-embed');
            var image = trigger.getAttribute('data-image');
            var title = trigger.getAttribute('data-title') || '';
            if (!embed && !image) return false;

            p.modal.classList.toggle('is-video', !!embed);
            p.modal.classList.toggle('is-image', !embed);
            if (embed) {
                p.iframe.title = title;
                p.iframe.src = embed;
            } else {
                p.img.alt = title;
                p.img.src = image;
            }
            p.modal.classList.add('is-open');
            p.modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            lastTrigger = trigger;
            p.close.focus();
            return true;
        }

        function close() {
            var p = parts();
            if (!p || !p.modal.classList.contains('is-open')) return;
            p.modal.classList.remove('is-open', 'is-video', 'is-image');
            p.modal.setAttribute('aria-hidden', 'true');
            p.iframe.src = ''; // stop playback
            p.img.src = '';
            document.body.style.overflow = '';
            if (lastTrigger && document.contains(lastTrigger)) lastTrigger.focus();
            lastTrigger = null;
        }

        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('.js-media-open');
            if (trigger) {
                if (open(trigger)) e.preventDefault();
                return;
            }
            if (e.target.closest('[data-media-close]')) close();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') close();
        });
    })();
</script>
