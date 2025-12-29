// import Swiper bundle with all modules installed
import Swiper from 'swiper/bundle';
import sbjs from 'sourcebuster';
import IMask from 'imask';

window.addEventListener('scroll', () => {
    const toTopButton = document.querySelector('.js-to-top');

    if (toTopButton) {
        if (window.scrollY > window.innerHeight) {
            if (!toTopButton.classList.contains('is-active'))
                toTopButton.classList.add('is-active')
        } else {
            if (toTopButton.classList.contains('is-active'))
                toTopButton.classList.remove('is-active')
        }
    }
})

document.addEventListener("DOMContentLoaded", () => {
    sbjs.init({
            domain: {
                host: 'academy.tsus.ru',
                isolate: false,
            }
        }
    );

    triggerAgreementCheckbox();

    const swiper = new Swiper('.slider-home .swiper', {
        loop: true,
        speed: 500,
        simulateTouch: false,
        pagination: {
            el: '.slider-home .swiper-pagination',
            clickable: true
        },
        navigation: {
            nextEl: '.slider-home .swiper-button-next',
            prevEl: '.slider-home .swiper-button-prev',
        }
    });

    const contentSliders = document.querySelectorAll('.js-content-slider');

    contentSliders.forEach((item) => {
        const swiper = new Swiper(item.querySelector('.swiper'), {
            loop: true,
            speed: 500,
            simulateTouch: false,
            pagination: {
                el: item.querySelector('.swiper-pagination'),
                // clickable: true
            },
            navigation: {
                nextEl: item.querySelector('.swiper-button-next'),
                prevEl: item.querySelector('.swiper-button-prev'),
            }
        })
    })

    // добавялем маску к полю номера телефона в формах
    document.querySelectorAll('input[type="tel"]').forEach((item) => {
        const mask = IMask(item, {
            mask: [
                {
                    mask: '+0 000 000-00-00',
                },
            ]
        });
    });

    // Открываем сайдбар
    document.querySelectorAll('.js-sidebar-button').forEach(item => {
        item.addEventListener('click', () => {
            document.querySelector('.js-sidebar').classList.toggle('is-active');

            document.querySelector('.js-sidebar-overlay').classList.toggle('is-active');

            document.querySelectorAll('.js-sidebar-button').forEach(item => item.classList.toggle('is-active'));
        })
    })

    // закрываем сайдбар
    document.querySelector('.js-sidebar-overlay').addEventListener('click', (event) => {
        document.querySelector('.js-sidebar').classList.remove('is-active');

        event.currentTarget.classList.remove('is-active');

        document.querySelectorAll('.js-sidebar-button').forEach(item => item.classList.remove('is-active'));
    })


    // Открыввем/скрываем модальное окно по клику
    document.querySelectorAll('.js-modal-btn').forEach((item) => {
        item.addEventListener('click', (event) => {

            const modal = document.getElementById(event.currentTarget.getAttribute('data-href'));

            // not null
            if (modal) {
                modal.classList.toggle('is-active');
                document.querySelector('body').classList.toggle('no-scroll');
            }
        })
    })

    // Клик по кнопке закрытия в мадальном окне
    document.querySelectorAll('.js-modal-close').forEach((item) => {
        item.addEventListener('click', () => {
            closeAllModals();
        })
    })

    // Скролл до блока
    document.querySelectorAll('.js-scroll-to').forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault();

            // remove # from href attribute
            const scrollToElement = document.getElementById(item.getAttribute('href').slice(1));

            scrollToBlock(scrollToElement);
        })
    })

    // Скролл страницы до блока
    document.querySelectorAll('.js-article-subject a').forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault();

            // remove # from href attribute
            const scrollToElement = document.getElementById(item.getAttribute('href').slice(1));

            scrollToBlock(scrollToElement);
        })
    })

    // Скролл к верху страницы
    document.querySelector('.js-to-top')?.addEventListener('click', (e) => {
        e.preventDefault();

        scrollToBlock(document.querySelector('body'));
    })

    // Показываем/скрываем программу мероприятия
    document.querySelector('.js-event-program--button')?.addEventListener('click', (event) => {
        event.currentTarget.classList.contains('is-active') || scrollToBlock(event.currentTarget);

        event.currentTarget.classList.toggle('is-active');

        document.querySelector('.js-event-program').classList.toggle('is-active');
    });

    // Навигация по документации
    document.querySelectorAll('.js-docs-nav-item').forEach((item) => {
        item.querySelector('.js-docs-nav-item--link').addEventListener('click', (event) => {
            console.log(event)
            event.currentTarget.classList.toggle('--is-active');

            item.querySelector('.js-docs-nav-item--subnav').classList.toggle('--is-active');
        });
    })

    // Блок навигации по документации на адаптиве
    document.querySelectorAll('.js-docs-nav-dropdown').forEach((item) => {
        item.querySelector('.js-docs-nav-dropdown--button').addEventListener('click', (event) => {
            const button = event.currentTarget;
            const wrap = item.querySelector('.js-docs-nav-dropdown--wrap');
            const body = document.querySelector('body');

            if(button.classList.contains('--is-active')){
                button.classList.remove('--is-active')
                wrap.classList.remove('--is-active')
                // body.classList.remove('no-scroll')
            } else {
                button.classList.add('--is-active')
                wrap.classList.add('--is-active')
                // body.classList.add('no-scroll')
            }
        });
    })


    // Вставляем YouTube видео по нажатию на картинку
    const arYouTubeVideoCovers = document.querySelectorAll('.js-yt-video');

    if (arYouTubeVideoCovers.length > 0) {
        // Вставляем скрипт YouTube Iframe API
        const tag = document.createElement('script');

        tag.src = "https://www.youtube.com/iframe_api";

        const firstScriptTag = document.getElementsByTagName('script')[0];

        firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

        // Массив для всех плееров на странице
        window.ytIframePlayers = [];

        window.onYouTubeIframeAPIReady = () => {
            arYouTubeVideoCovers.forEach((item) => {
                const link = item.querySelector('.js-yt-video--link');
                const videoContainer = item.querySelector('.js-yt-video--iframe')
                link.addEventListener('click', (event) => {
                    event.preventDefault();

                    let youTubeVideoID = event.currentTarget.dataset.videoId;

                    if (youTubeVideoID.indexOf('https://www.youtube.com/watch?v=') === 0) {
                        youTubeVideoID = youTubeVideoID.slice(32);
                    } else if (youTubeVideoID.indexOf('https://youtu.be/') === 0) {
                        // для урлов вида https://youtu.be/<ID_VIDEO>?t=<START_SECOND> нужно заменить ? на &
                        youTubeVideoID = youTubeVideoID.slice(17).replace('?', '&');
                    }

                    if (youTubeVideoID) {
                        // создаем плеер по ID и вставляем на странице
                        videoContainer.classList.add('--is-active');
                        const player = new YT.Player(videoContainer, {
                            videoId: youTubeVideoID,
                            playerVars: {rel: 0},
                            events: {
                                onReady: function (event) {
                                    // добавляем плеер в массив
                                    window.ytIframePlayers.push(event.target);
                                    // запускаем видео
                                    event.target.playVideo()
                                },
                                onStateChange: function (event) {
                                    // останаливаем все видео при запуске текущего
                                    if (event.data === YT.PlayerState.PLAYING) {
                                        for (let i = 0; i < window.ytIframePlayers.length; i++) {
                                            // сраниваем URL видео
                                            if (window.ytIframePlayers[i].getVideoUrl() !== event.target.getVideoUrl()) {
                                                window.ytIframePlayers[i].pauseVideo();
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    }
                });
            })
        }
    }

    // Отправляем событие в roistat по клику
    document.querySelectorAll('.js-roistat-event').forEach((item) => {
        item.addEventListener('click', (event) => {
            roistatEventSend(event.currentTarget.getAttribute('data-roistat-event'));
        })
    });

    // Окно сообщения
    if (document.cookie !== '') {
        const noticeCookie = Number(getCookie('notice-message'));
        const noticeCookieDuration = 60 * 60 * 24 * 5
        const currentDateTime = Math.round(new Date().getTime() / 1000);

        if (noticeCookie === null) {
            // Устанавливаем куки
            setCookie('notice-message', currentDateTime);
            setCookie('notice-is-closed', 'N')

            // console.log(getCookie('notice-message'));
        } else if (currentDateTime >= noticeCookie) {
            // Если сообщение не показывалось заданное количество времени - показываем сообщение и устанавливаем куки
            showNoticeMessage();

            setCookie('notice-message', currentDateTime + noticeCookieDuration)
            setCookie('notice-is-closed', 'N')
        } else {
            // Иначе - сообщение показывалось - нужно проверить, не закрывал ли его пользователь
            if (getCookie('notice-is-closed') === 'N' || getCookie('notice-is-closed') === null) {
                // Если не закрывал показывааем сообещение снова
                showNoticeMessage();
            }
        }

        document.querySelectorAll('.js-bottom-notice--close').forEach((el) => {
            el.addEventListener('click', () => {
                hideNoticeMessage();
                setCookie('notice-is-closed', 'Y');
            })
        })
    }

    // Фильтра
    document.querySelectorAll('.js-filter').forEach((el) => {
        el.querySelector('.js-filter--button')?.addEventListener('click', (item) => {
            item.currentTarget.classList.toggle('--is-active');
            el.querySelector('.js-filter--wrap').classList.toggle('--is-active');
        })

        el.querySelector('.js-filter--close')?.addEventListener('click', (item) => {
            item.currentTarget.classList.remove('--is-active');
            el.querySelector('.js-filter--wrap').classList.remove('--is-active');
        })
    })

    document.querySelectorAll('.js-filter').forEach((el) => {
        el.querySelector('.js-filter--more')?.addEventListener('click', (item) => {
            item.currentTarget.classList.remove('--is-active');
            el.querySelector('.js-filter--list').classList.add('--is-active');
        })
    })
})

// Чекбокс для плагина Contact Form 7 - для защиты от спама. Если чебокс включен, то форма не отправится
const triggerAgreementCheckbox = () => {
    document.querySelectorAll('.js-agreement').forEach(item => {
        // если чекбок включен => нужно его выключать
        item.checked ? item.click() : console.log('is already unchecked');
    })
}

// открываем модальное окно по значению аттрибута ID у соответсвующего HTML тега
const openModalByID = (modalID) => {
    const modal = document.querySelector('#' + modalID);

    if (modal) {
        console.log(`open ${modalID} modal`)
        modal.classList.toggle('is-active');
        document.querySelector('body').classList.add('no-scroll');
    }
}

// закрываем все модальные окна
const closeAllModals = () => {
    document.querySelectorAll('.js-modal').forEach((item) => {
        item.classList.remove('is-active');
        document.querySelector('body').classList.remove('no-scroll');
    })
}

window.closeAllModals = closeAllModals;

window.openModalByID = openModalByID;

const scrollToBlock = (el) => {
    window.scrollBy({
        top: el ? el.getBoundingClientRect().top - 100 : 0,
        behavior: 'smooth'
    });
}

// Contact form callback after success
document.addEventListener('wpcf7mailsent', function (Event) {
    closeAllModals();

    const inputs = Event.detail.inputs;

    let successModalFormID;
    let successURL;
    let formNameToStatistic;

    for (let i = 0; i < inputs.length; i++) {
        if (inputs[i].name === 'success-message-id') {
            successModalFormID = inputs[i].value;
        }
        if (inputs[i].name === 'formname' && inputs[i].value !== '') {
            formNameToStatistic = inputs[i].value;
        }
        if (inputs[i].name === 'success-url') {
            successURL = inputs[i].value;
        }
    }

    if (typeof successURL !== 'undefined') {
        setTimeout(() => {
            window.location.href = successURL;
        }, 100)
    } else {
        openModalByID(typeof successModalFormID !== 'undefined' ? successModalFormID : 'success');
    }

    setTimeout(triggerAgreementCheckbox, 1000);

    roistatEventSend(formNameToStatistic)
    // ym(85226113,'reachGoal','FORM_' + event.detail.contactFormId);
}, false);

// Send Event to roistat
const roistatEventSend = (eventName) => {
    if (typeof roistat !== 'undefined' && typeof eventName !== 'undefined' && eventName !== '') {
        roistat.event.send(eventName)
    }
}

// Показываем сообщение
const showNoticeMessage = () => {
    document.querySelector('.js-bottom-notice')?.classList.add('--is-active');
    document.querySelector('body').classList.add('--has-bottom-notice');
}

// Показываем сообщение
const hideNoticeMessage = () => {
    setCookie('notice-is-closed', true);
    document.querySelector('.js-bottom-notice')?.classList.remove('--is-active');
    document.querySelector('body').classList.remove('--has-bottom-notice');
}

// устанавливаем куки
const setCookie = (name, value) => {
    document.cookie = name + '=' + value + '; expires=' + Math.round(new Date().getTime() / 1000) + (60 * 60 * 24 * 180) + '; path=/';
}

// получаем куки - возвращаем String
const getCookie = (name) => {
    const arCookie = document.cookie.split(';');

    // console.log(arCookie);

    for (let i = 0; i < arCookie.length; i++) {
        let elem = arCookie[i]

        if (elem[0] === ' ') {
            elem = elem.substring(1);
        }

        if (elem.indexOf(name) === 0) {
            return elem.split('=')[1];
        }
    }

    return null;
}