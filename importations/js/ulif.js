$('#myModal').on('shown.bs.modal', function () {
    $('#myInput').trigger('focus')
})

$('#citation').carousel();

$('.partners').slick({
    autoplay: true,
    dots: true,
    arrows: false,
    centerMode: true,
    centerPadding: '60px',
    slidesToShow: 5,
    responsive: [
        {
            breakpoint: 768,
            settings: {
                dots: true,
                arrows: true,
                centerMode: true,
                centerPadding: '40px',
                slidesToShow: 1
            }
        },
        {
            breakpoint: 480,
            settings: {
                arrows: true,
                dots: true,
                centerPadding: '40px',
                slidesToShow: 1
            }
        },
        {
            breakpoint: 360,
            settings: {
                arrows: false,
                dots: true,
                centerPadding: '40px',
                slidesToShow: 1
            }
        }
    ]
});

$('.temoignages').slick({
    autoplay: true,
    dots: true,
    arrows: false,
    // centerMode: true,
    centerPadding: '60px',
    slidesToShow: 3,
    responsive: [
        {
            breakpoint: 768,
            settings: {
                dots: true,
                arrows: true,
                centerMode: true,
                centerPadding: '40px',
                slidesToShow: 1
            }
        },
        {
            breakpoint: 480,
            settings: {
                arrows: true,
                dots: true,
                centerMode: true,
                centerPadding: '40px',
                slidesToShow: 1
            }
        }
    ]
});