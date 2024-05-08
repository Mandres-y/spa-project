$(document).ready(function() {

    // verification si la bouton pour afficher la barre de recherche est cliquer
    $('#search-btn').on('click', function(){
        
        $('.search-bar').fadeIn(2000)
        $('.search-bar').css({
            'display': 'flex',
            'align-items': 'center',
            'justify-content': 'center'   

        });

    })
    $('#close-btn').on('click', function(){
       $('.search-bar').fadeOut(2000)
    })
})

$(document).ready(function() {
    $('#icons').on('click', function() {
        $('#nav').toggleClass('active')
    })
})
/* Front page Service carousel */
