$(document).ready(() => {

    // gestion boutton d'ajout au panier
    $('.addToChart').on('click', function() {
        const article_id = $(this).data('article-id')

        // AJAX pour ajouter l'article au pannier
        $.ajax({
            type: 'post',
            url: ajax_object.ajax_url,
            data: {action: 'add_article_to_chart',
                    article_id: article_id},
            success: (datas) => {
                if(datas === 'add_to_chart_done') {
                    alert('article ajouter!')
                }
            },
            error: () => alert('error')
        })
    })
})