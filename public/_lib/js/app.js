$(function () {

    $.each($('.listmenu .menu'), function (index, value) {
        if (window.location.href == $(this).attr('href')) {
            $(this).parentsUntil('.has-arrow').addClass('active');
            $(this).addClass('active');
            return false;
        }
    });
    
    $('[data-toggle="tooltip"]').tooltip();

    $(".search").click(function () {
        $("#search-panel").fadeToggle();
        $("#search-panel .input-search").focus();
    });

    $(".sidebar-nav li a").addClass('ripple-effect');
    $(".navbar-nav li a").addClass('ripple-effect');


    // Metis Menu
    $("#menu1").metisMenu();

    // Ripple Effect
    $(".ripple-effect").click(function (e) {
        var rippler = $(this);

        // create .ink element if it doesn't exist
        if (rippler.find(".ink").length == 0) {
            rippler.append("<span class='ink'></span>");
        }

        var ink = rippler.find(".ink");

        // prevent quick double clicks
        ink.removeClass("animate");

        // set .ink diametr
        if (!ink.height() && !ink.width()) {
            var d = Math.max(rippler.outerWidth(), rippler.outerHeight());
            ink.css({
                height: d,
                width: d
            });
        }

        // get click coordinates
        var x = e.pageX - rippler.offset().left - ink.width() / 2;
        var y = e.pageY - rippler.offset().top - ink.height() / 2;

        // set .ink position and add class .animate
        ink.css({
            top: y + 'px',
            left: x + 'px'
        }).addClass("animate");
    });

    // Show / Hide upload file SK    

    $(document).ready(function () {
        if ($(window).width() < 768) {
            $('#wrapper').removeClass('toggled');
            $('#wrapper').addClass('mobileToggled');
            $('#nav-role').addClass('mx-auto');
        } else if ($(window).width() >= 600) {
            $('#nav-role').removeClass('mx-auto');
        } else {
            $('#wrapper').removeClass('mobileToggled');
            $('#wrapper').addClass('toggled');
            $('#nav-role').removeClass('mx-auto');
        }

        $(window).resize(function () {
            if ($(this).width() < 768) {
                $('#wrapper').removeClass('toggled');
                $('#wrapper').addClass('mobileToggled');
                $('#nav-role').addClass('mx-auto');
            } else if ($(this).width() >= 600) {
                $('#nav-role').removeClass('mx-auto');
            } else {
                $('#wrapper').removeClass('mobileToggled');
                $('#wrapper').addClass('toggled');
                $('#nav-role').removeClass('mx-auto');
            }
        });

        $("#menu-toggle").click(function (e) {
            e.preventDefault();
            $("#wrapper").toggleClass("mobileToggled");
            $("#wrapper").toggleClass("toggled");

        });

        $(document).on('click', '.modal .select2-container', function () {
            $('.select2-container--open').css('z-index', 999999);
        });
    });

    $('#pills-tab a').on('click', function (e) {
        e.preventDefault();
        let currentDiv = $(this).attr('href');
        let olderDiv = $('#pills-tabContent').find('.active');
        olderDiv.removeClass('active');
        olderDiv.removeClass('show');
        let setCurrentDiv = $('#pills-tabContent').find(currentDiv);
        setCurrentDiv.addClass('active show');
    });
})

function re_init_tooltip() {
    $('[data-toggle="tooltip"]').tooltip();
}