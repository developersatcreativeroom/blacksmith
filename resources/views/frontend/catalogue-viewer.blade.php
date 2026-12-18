<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>E-Catalogue</title>
    @include('frontend.partials.organization-schema')
    @include('frontend.partials.breadcrumb-schema')
    <style>
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            background: #525659;
            overflow-x: hidden;
        }
        #toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            padding: 8px 12px;
            background: #323639;
            color: #fff;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        #toolbar button {
            background: #4a4e52;
            color: #fff;
            border: none;
            border-radius: 4px;
            padding: 6px 12px;
            cursor: pointer;
            font-size: 14px;
        }
        #toolbar button:disabled {
            opacity: 0.4;
            cursor: default;
        }
        #pagesContainer {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 10px;
            max-width: 100%;
        }
        .pdf-page-wrap {
            max-width: 100%;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .pdf-page-wrap canvas {
            display: block;
            max-width: 100%;
            height: auto;
        }
        #loadingMsg {
            color: #fff;
            text-align: center;
            padding: 40px 10px;
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>

    <div id="toolbar">
        <button id="prevBtn">&#8592; Prev</button>
        <span id="pageInfo">Page 1 / ?</span>
        <button id="nextBtn">Next &#8594;</button>
    </div>

    <div id="loadingMsg">Loading catalogue…</div>
    <div id="pagesContainer"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        var pdfUrl = '{{ route('catalogues.index') }}';
        var pagesContainer = document.getElementById('pagesContainer');
        var loadingMsg = document.getElementById('loadingMsg');
        var pageInfo = document.getElementById('pageInfo');
        var prevBtn = document.getElementById('prevBtn');
        var nextBtn = document.getElementById('nextBtn');

        var pdfDoc = null;
        var totalPages = 0;
        var currentPage = 1;
        var renderedCanvases = {};

        function getRenderWidth() {
            return Math.min(window.innerWidth - 20, 1000);
        }

        function renderPage(pageNum) {
            if (renderedCanvases[pageNum] || !pdfDoc) {
                return;
            }
            renderedCanvases[pageNum] = true;

            pdfDoc.getPage(pageNum).then(function (page) {
                var viewport = page.getViewport({ scale: 1 });
                var scale = getRenderWidth() / viewport.width;
                var scaledViewport = page.getViewport({ scale: scale });

                var canvas = document.getElementById('page-canvas-' + pageNum);
                var context = canvas.getContext('2d');
                canvas.width = scaledViewport.width;
                canvas.height = scaledViewport.height;

                page.render({
                    canvasContext: context,
                    viewport: scaledViewport,
                });
            });
        }

        function buildPageSlots() {
            for (var i = 1; i <= totalPages; i++) {
                var wrap = document.createElement('div');
                wrap.className = 'pdf-page-wrap';
                wrap.id = 'page-wrap-' + i;

                var canvas = document.createElement('canvas');
                canvas.id = 'page-canvas-' + i;

                wrap.appendChild(canvas);
                pagesContainer.appendChild(wrap);
            }
        }

        function goToPage(num) {
            if (num < 1 || num > totalPages) {
                return;
            }
            currentPage = num;
            updateToolbar();

            var target = document.getElementById('page-wrap-' + num);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            renderPage(num);
            if (num + 1 <= totalPages) {
                renderPage(num + 1);
            }
        }

        function updateToolbar() {
            pageInfo.textContent = 'Page ' + currentPage + ' / ' + totalPages;
            prevBtn.disabled = currentPage <= 1;
            nextBtn.disabled = currentPage >= totalPages;
        }

        prevBtn.addEventListener('click', function () {
            goToPage(currentPage - 1);
        });

        nextBtn.addEventListener('click', function () {
            goToPage(currentPage + 1);
        });

        // Render whichever pages have scrolled into view (lazy rendering).
        var observer = null;

        function setupLazyRender() {
            observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var num = parseInt(entry.target.id.replace('page-wrap-', ''), 10);
                        renderPage(num);
                        currentPage = num;
                        updateToolbar();
                    }
                });
            }, { rootMargin: '200px 0px' });

            for (var i = 1; i <= totalPages; i++) {
                var el = document.getElementById('page-wrap-' + i);
                if (el) {
                    observer.observe(el);
                }
            }
        }

        pdfjsLib.getDocument({ url: pdfUrl, disableAutoFetch: true, disableStream: false }).promise.then(function (doc) {
            pdfDoc = doc;
            totalPages = doc.numPages;

            loadingMsg.style.display = 'none';
            buildPageSlots();
            updateToolbar();
            renderPage(1);
            renderPage(2);
            setupLazyRender();
        }).catch(function (err) {
            loadingMsg.textContent = 'Unable to load catalogue. Please try the download option instead.';
        });

        window.addEventListener('resize', function () {
            renderedCanvases = {};
            if (currentPage) {
                renderPage(currentPage);
            }
        });
    </script>

</body>
</html>
