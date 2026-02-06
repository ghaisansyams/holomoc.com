$(document).ready(function() {
    let currentIndex = 0;
    const mediaData = window.productMediaData || [];
    const totalItems = mediaData.length;
    
    const $thumbnailsContainer = $('#mediaThumbnails');
    const $wrapper = $('.media-thumbnails-wrapper');

    function calculateScroll() {
        // Get actual thumbnail size based on screen width
        let itemWidth = 80;
        const screenWidth = $(window).width();
        
        if (screenWidth <= 576) {
            itemWidth = 50;
        } else if (screenWidth <= 768) {
            itemWidth = 60;
        }
        
        const gap = 8;
        const wrapperWidth = $wrapper.width();
        const containerWidth = wrapperWidth;
        const visibleItems = Math.floor(containerWidth / (itemWidth + gap));
        
        // Hitung total width dari semua thumbnails
        const totalWidth = (totalItems * itemWidth) + ((totalItems - 1) * gap);
        
        // Cek apakah semua thumbnail muat dalam wrapper
        const canFitAll = totalWidth <= wrapperWidth;
        
        return {
            itemWidth: itemWidth + gap,
            visibleItems: Math.max(1, visibleItems),
            maxScroll: Math.max(0, totalItems - visibleItems),
            totalWidth: totalWidth,
            wrapperWidth: wrapperWidth,
            canFitAll: canFitAll
        };
    }

    function updateCenteredState() {
        const scroll = calculateScroll();
        
        // Toggle class centered berdasarkan apakah semua thumbnail muat
        if (scroll.canFitAll) {
            $wrapper.addClass('centered');
        } else {
            $wrapper.removeClass('centered');
        }
    }

    function updateThumbnailsPosition(scrollIndex) {
        if (totalItems === 0) return;
        
        const scroll = calculateScroll();
        
        // Update centered state
        updateCenteredState();
        
        // Jika semua thumbnail muat dalam wrapper (ada space tersisa)
        if (scroll.canFitAll) {
            $thumbnailsContainer.css('transform', 'translateX(0)');
            $('#thumbPrev, #thumbNext').hide();
            return;
        }
        
        // Jika tidak muat (overflow), gunakan edge alignment dengan scroll
        // Show arrows
        $('#thumbPrev, #thumbNext').show();
        
        // Hitung translateX agar thumbnail pertama dan terakhir sejajar dengan viewer
        let translateX = -(scrollIndex * scroll.itemWidth);
        
        // Batasi translateX agar thumbnail terakhir tidak melewati batas kanan
        const minTranslate = -(scroll.totalWidth - scroll.wrapperWidth);
        translateX = Math.max(minTranslate, translateX);
        
        $thumbnailsContainer.css('transform', `translateX(${translateX}px)`);
        
        // Update button states
        $('#thumbPrev').prop('disabled', scrollIndex <= 0);
        $('#thumbNext').prop('disabled', scrollIndex >= scroll.maxScroll);
    }

    function updateMainViewer(index) {
        if (totalItems === 0) return;
        
        const $mainViewer = $('#mainViewer');
        const media = mediaData[index];

        $mainViewer.find('iframe, .video-thumbnail, > img').remove();
        $('#imageFullscreenBtn').hide();

        if (media.type === 'image') {
            const $img = $(`<img src="${media.url}" alt="${media.url}">`);
            $mainViewer.prepend($img);
            $('#imageFullscreenBtn').show();
        } else {
            $mainViewer.prepend(`
                <div class="video-thumbnail" data-embed="${media.embed}">
                    <img src="${media.thumb}" alt="Video thumbnail">
                    <div class="play-button"></div>
                </div>
            `);
        }

        currentIndex = index;
        
        // Update active state
        $('.media-thumbnail-item').removeClass('active');
        $(`.media-thumbnail-item[data-index="${index}"]`).addClass('active');
    }

    function scrollToShowIndex(targetIndex) {
        const scroll = calculateScroll();
        
        // Jika item muat semua, tidak perlu scroll
        if (scroll.canFitAll) {
            return;
        }
        
        let newScrollIndex = Math.floor(targetIndex - scroll.visibleItems / 2);
        
        // Batasi scroll index
        newScrollIndex = Math.max(0, Math.min(newScrollIndex, scroll.maxScroll));
        
        updateThumbnailsPosition(newScrollIndex);
    }

    $('#imageFullscreenBtn').on('click', function () {
        const viewer = document.getElementById('mainViewer');

        if (!document.fullscreenElement) {
            viewer.requestFullscreen().catch(err => {
                console.log('Fullscreen error:', err);
            });
            $(this).text('✕');
        } else {
            document.exitFullscreen();
            $(this).text('⛶');
        }
    });

    $(document).on('fullscreenchange', function() {
        if (!document.fullscreenElement) {
            $('#imageFullscreenBtn').text('⛶');
        }
    });

    $(document).on('click', '.media-thumbnail-item', function() {
        const index = parseInt($(this).data('index'));
        updateMainViewer(index);
        scrollToShowIndex(index);
    });

    $(document).on('click', '.video-thumbnail', function() {
        const embedUrl = $(this).data('embed');
        const $container = $(this).parent();
        
        $(this).remove();
        
        const $iframe = $(`
            <iframe 
                src="${embedUrl}?autoplay=1&rel=0" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
            </iframe>
        `);
        
        $container.append($iframe);
        $('#imageFullscreenBtn').hide();
    });

    let currentScrollIndex = 0;

    $('#thumbPrev').click(function() {
        if (currentScrollIndex > 0) {
            currentScrollIndex--;
            updateThumbnailsPosition(currentScrollIndex);
        }
    });

    $('#thumbNext').click(function() {
        const scroll = calculateScroll();
        if (currentScrollIndex < scroll.maxScroll) {
            currentScrollIndex++;
            updateThumbnailsPosition(currentScrollIndex);
        }
    });

    $(document).keydown(function(e) {
        if (totalItems === 0) return;
        if ($('#mainViewer iframe').length > 0) return;

        if (e.keyCode === 37) { // Left arrow
            const newIndex = currentIndex > 0 ? currentIndex - 1 : 0;
            updateMainViewer(newIndex);
            scrollToShowIndex(newIndex);
        } else if (e.keyCode === 39) { // Right arrow
            const newIndex = currentIndex < totalItems - 1 ? currentIndex + 1 : totalItems - 1;
            updateMainViewer(newIndex);
            scrollToShowIndex(newIndex);
        }
    });

    let resizeTimeout;
    $(window).resize(function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            const scroll = calculateScroll();
            currentScrollIndex = Math.min(currentScrollIndex, scroll.maxScroll);
            updateThumbnailsPosition(currentScrollIndex);
        }, 250);
    });

    // Initialize
    if (totalItems > 1) {
        updateCenteredState();
        updateThumbnailsPosition(0);
    }
});