/**
 * Работа с URL-параметрами текущей страницы.
 * @type {URLSearchParams}
 */
const urlParams = new URLSearchParams(window.location.search);

/**
 * Получение значения UTM-параметра из URL.
 * @type {string | null}
 */
const utmParam = urlParams.get('utm');

/**
 * Отправляет статистику на сервер.
 * @function
 * @async
 * @param {string} elem - Название события, которое нужно отправить.
 * @returns {Promise<Response | void>} - Промис, результатом которого является ответ сервера,
 * либо void в случае ошибки.
 * @description
 * Данная функция отправляет на сервер статистическую информацию о событии, имя которого
 * передается в качестве аргумента. В URL запроса добавляются также UTM-параметры (если они
 * есть), а также размеры экрана пользователя. В случае ошибки во время запроса, ошибка
 * будет выведена в консоль.
 */
function sendStats(elem) {
    const urlParams = new URLSearchParams(window.location.search);
    const utmParam = urlParams.get('utm');
    const screenWidth = window.screen.width;
    const screenHeight = window.screen.height;
    const fetchUrl = utmParam ?
        `s.php?q=${elem}&utm=${utmParam}&height=${screenHeight}&width=${screenWidth}` :
        `s.php?q=${elem}&height=${screenHeight}&width=${screenWidth}`;
    return fetch(fetchUrl)
        .then(response => response.json())
        .catch(error => {
            console.error('Error fetching data:', error);
        });
}

// Отправляет статистику при загрузке страницы.
sendStats('view');

/**
 * Обработчик события unload.
 * @listens window#unload
 */
window.addEventListener('unload', function (e) {
    sendStats('close');
});

/**
 * Обработчик события изменения видимости страницы.
 * @listens document#visibilitychange
 */
document.addEventListener("visibilitychange", function () {
    if (document.visibilityState === 'hidden') {
        sendStats('hide');
    } else {
        sendStats('reopen');
    }
});

/**
 * Пример для ссылки или кнопки
 */
//onclick="sendStats('btn3')"