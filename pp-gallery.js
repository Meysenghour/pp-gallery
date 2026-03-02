jQuery(document).ready(function($){

    let frame;
    let index = 0;
    let interval;

    function renderGallery(images){
        const grid = $('#pp-grid');
        const main = $('#pp-active-image');
        const hidden = $('#pp-gallery-data');

        grid.html('');
        hidden.val(JSON.stringify(images));

        if(images.length){
            main.attr('src', images[0]);
        }

        images.forEach((url, i)=>{
            const img = $('<img>')
                .attr('src', url)
                .addClass('pp-thumb')
                .on('click', function(){
                    index = i;
                    main.attr('src', url);
                    $('.pp-thumb').removeClass('active');
                    $(this).addClass('active');
                });

            if(i === 0) img.addClass('active');
            grid.append(img);
        });

        startAutoplay(images);
    }

    function startAutoplay(images){
        clearInterval(interval);
        interval = setInterval(()=>{
            if(!images.length) return;
            index = (index + 1) % images.length;
            $('#pp-active-image').attr('src', images[index]);
            $('.pp-thumb').removeClass('active').eq(index).addClass('active');
        }, 3000);
    }

    $('#pp-add-gallery').on('click', function(e){
        e.preventDefault();

        if(frame){
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Select Feature Gallery Images',
            button: { text: 'Use Images' },
            multiple: true,
            library: { type: 'image' }
        });

        frame.on('select', function(){
            const attachments = frame.state().get('selection').toJSON();
            const urls = attachments.map(item => item.url);
            renderGallery(urls);
        });

        frame.open();
    });

    const saved = $('#pp-gallery-data').val();
    if(saved){
        renderGallery(JSON.parse(saved));
    }

    $('#pp-pause').on('click', function(){
        clearInterval(interval);
        $('#pp-pause').hide();
        $('#pp-play').show();
    });

    $('#pp-play').on('click', function(){
        const images = JSON.parse($('#pp-gallery-data').val() || '[]');
        startAutoplay(images);
        $('#pp-play').hide();
        $('#pp-pause').show();
    });

});