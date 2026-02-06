        @if (app()->environment('production') && env('GOOGLE_ANALYTICS_ID'))
            <!-- Google tag (gtag.js) -->
            <script async src="https://www.googletagmanager.com/gtag/js?id={{ env('GOOGLE_ANALYTICS_ID') }}"></script>
            <script>
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());

                gtag('config', '{{ env('GOOGLE_ANALYTICS_ID') }}');
            </script>
        @endif
        <!-- Link of JS files -->
        <script src="{{ asset('assets/frontpage/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/frontpage/js/megamenu.js') }}"></script>
        <script src="{{ asset('assets/frontpage/js/swiper-bundle.min.js') }}"></script>
        <script src="{{ asset('assets/frontpage/js/fslightbox.js') }}"></script>
        <script src="{{ asset('assets/frontpage/js/gsap.min.js') }}"></script>
        <script src="{{ asset('assets/frontpage/js/scrollTrigger.min.js') }}"></script>
        <script src="{{ asset('assets/frontpage/js/SplitText.min.js') }}"></script>
        <script src="{{ asset('assets/frontpage/js/customEase.js') }}"></script>
        <script src="{{ asset('assets/frontpage/js/aos.js') }}"></script>
        <script src="{{ asset('assets/frontpage/js/main.js') }}"></script>
        <script src="{{ asset('assets/frontpage/js/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/frontpage/js/select2.min.js') }}"></script>
        <script>
            // Convert oembed to iframe
            document.addEventListener("DOMContentLoaded", function() {
              document.querySelectorAll('oembed[url]').forEach(function(element) {
                const url = element.getAttribute('url');
                if (url.includes("youtube.com")) {
                  const iframe = document.createElement('iframe');
                  iframe.setAttribute('width', '560');
                  iframe.setAttribute('height', '315');
                  iframe.setAttribute('src', url);
                  iframe.setAttribute('frameborder', '0');
                  iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
                  iframe.setAttribute('allowfullscreen', '');
                  element.parentNode.replaceChild(iframe, element);
                }
              });
            });
        </script>
        @stack('script-js')
    </body>
</html>
