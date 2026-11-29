const articles = document.querySelector('.articles');
const form = document.querySelector('#article_form');

const name_input = document.querySelector('#name');
const text_input = document.querySelector('#text');
const id_input = document.querySelector('#id');

const credentials = btoa('admin:password');

function addArticleToPage(item) {
    const listElement = document.createElement('li');
    listElement.classList.add('articles-list');

    const title = document.createElement('h2');
    title.textContent = item.name;
    const img = document.createElement('img');


    if (item.img == null) {
        img.src = '../uploads/placeholder.png';
    }
    else {
        let src = '../' + item.img;
        img.src = src
    }

    img.classList.add('articles-img');

    const text = document.createElement('p');

    // УДАЛЕНИЕ СТАТЬИ
    const delete_button = document.createElement('button');
    delete_button.textContent = 'Удалить';
    delete_button.addEventListener('click', (e) => {
        e.preventDefault();
        const article_url = 'https://IV1-23-1.local/api/article/' + item.id;

        fetch(article_url, {
        method: 'DELETE'
        // headers: {
        //     'Content-Type': 'applications/json'
        // },
        // body: JSON.stringify({ id: item.id })
        })
        .then((response) => {
            if (!response.ok) {
                console.log("Ошибка сервера");
            }
            else {
                window.location.reload();
            }
            return response;
        })
        .then((result) => {
            
            console.log(result);
        });
    });

    // РЕДАКТИРОВАНИЕ СТАТЬИ
    const edit_button = document.createElement('button');
    edit_button.textContent = 'Редактировать';
    edit_button.addEventListener('click', (e) => {
        window.scrollTo({top: 0, behavior: 'smooth'});
        name_input.value = item.name;
        text_input.value = item.text;
        id_input.value = item.id;
    });

    text.textContent = item.text;
    listElement.appendChild(title);
    listElement.appendChild(img);
    listElement.appendChild(text);
    listElement.appendChild(delete_button);
    listElement.appendChild(edit_button);
    articles.appendChild(listElement);

}
const url = 'https://IV1-23-1.local/api/articles';

fetch(url)
    .then(data => data.json())
    .then(data => {
        console.log("Массив успешно получен:");

        console.log(data);
        data['articles'].map(addArticleToPage);
    });

// Добавление статьи
form.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(form);
    const article_name = formData.get('name');
    const article_text = formData.get('text');
    const article_img = formData.get('img');

    const payload = {
        articles: [
            {
                name: article_name,
                text: article_text,
                // img: article_img
            }
        ]
    };
    
    if (formData.get('id')) {
        const url_for_article = 'https://IV1-23-1.local/api/article/' + formData.get('id');
        fetch(url_for_article, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'applications/json'
        },
            body: JSON.stringify(payload)
        })
        .then((response) => {
            if (!response.ok) {
                console.log("Ошибка сервера");
            } 
            else {
                window.location.reload();
            }
            return response;
        })
        .then((result) => {
            console.log(result);
        });
    }
    else {
        fetch(url, {
            method: 'POST',
            headers: {
                // 'Authorization': `Basic ${credentials}`,
                'Content-Type': 'applications/json'
        },
            body: JSON.stringify(payload)
        })
        .then((response) => {
            if (!response.ok) {
                console.log("Ошибка сервера");
            } 
            return response;
        })
        .then((result) => {
            window.location.reload();
            console.log(result);
        });

        console.log(article_img);
    }

    
});