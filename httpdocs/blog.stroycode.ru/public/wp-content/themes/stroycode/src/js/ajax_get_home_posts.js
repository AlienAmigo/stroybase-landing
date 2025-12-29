document.addEventListener('DOMContentLoaded', () => {
    const postsAppendBlock = document.querySelector('.js-home-posts-load-more');
    const postsAppendLoader = document.querySelector('.js-home-posts-loader');

    // Последний запрос
    const lastPagedNumber = postsAppendBlock.dataset.lastPaged ? Number(postsAppendBlock.dataset.lastPaged) : 3
    // Количество постов на один запрос
    const postsPerPage = postsAppendBlock.dataset.postsPerPage ? Number(postsAppendBlock.dataset.postsPerPage) : 12

    let paged = postsAppendBlock.dataset.paged ? Number(postsAppendBlock.dataset.paged) : 3

    window.addEventListener('scroll', () => {
        // число пикселей насколько прокрутили окно
        let scrollY = window.scrollY ? window.scrollY : window.pageYOffset;

        // высота окна
        let windowHeight = window.innerHeight;

        // Позиция блока куда будем подгружать посты относительно верхней точки окна
        let postsAppendScrollY = postsAppendBlock?.offsetTop ?? 0;

        // Половина блока куда будем подгружать посты
        let postsAppendHeight = postsAppendBlock?.clientHeight ?? 0;

        // сравниваем позицию скролла с позицией старта для запроса
        // стартуем запрос когда скролл доходит до верха окна блока предудещего к блоку в который подгружем посты

        if (!postsAppendBlock.classList.contains('--is-completed')) {
            if ((scrollY > postsAppendScrollY - windowHeight * 1.5 + postsAppendHeight) && !postsAppendBlock.classList.contains('--is-loading')) {
                if (paged <= lastPagedNumber) {
                    // console.log(`paged ${paged}`)
                    // console.log(`lastPagedNumber ${lastPagedNumber}`)
                    getPosts();
                }
            }
        }
    })

    const getPosts = async function () {
        const body = new FormData();

        body.append('action', 'loadmore');
        body.append('paged_number', paged);
        body.append('posts_per_page', postsPerPage);

        // console.log('start loading')
        postsAppendBlock.classList.add('--is-active');
        postsAppendBlock.classList.add('--is-loading');
        postsAppendLoader.classList.add('--is-active');

        let response = await fetch(home_posts_ajax.url, {
            method: 'POST',
            body: body
        });

        if (response.ok) {
            const result = await response.text();

            postsAppendBlock.innerHTML += result;

            postsAppendBlock.classList.remove('--is-loading');
            postsAppendLoader.classList.remove('--is-active');
            paged++;
            // console.log('stop loading')

            if (paged > lastPagedNumber) {
                postsAppendBlock.classList.add('--is-completed');
                // console.log('completed')
            }
        } else {
            console.log(response.status);
        }
    }
})