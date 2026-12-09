const form = document.querySelector('#api-form');
const list = document.querySelector('#api-list');
const statusEl = document.querySelector('#api-status');
const reloadBtn = document.querySelector('#reload-api');

let news = [];
let busy = false;
let csrfToken = '';

function setBusy(value) {
    busy = value;
    document.querySelectorAll('#api-form button, #reload-api, #api-list button').forEach((button) => {
        button.disabled = value;
    });
    form.querySelectorAll('input, textarea, select').forEach((field) => {
        field.disabled = value;
    });
    list.setAttribute('aria-busy', String(value));
}

async function request(payload) {
    const options = payload === undefined ? {} : {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken,
        },
        body: JSON.stringify(payload),
    };

    let response;
    try {
        response = await fetch('api-news.php', options);
    } catch {
        throw new Error('Нет связи с сервером. Перед повтором обновите список.');
    }

    let data;
    try {
        data = await response.json();
    } catch {
        throw new Error('Сервер вернул не JSON. Проверьте ответ во вкладке Network.');
    }

    if (!response.ok) {
        throw new Error(data.error || `Ошибка HTTP ${response.status}`);
    }
    return data;
}

async function run(task) {
    if (busy) {
        return;
    }
    setBusy(true);
    statusEl.textContent = 'Выполняется запрос…';
    try {
        await task();
    } catch (error) {
        statusEl.textContent = error.message;
    } finally {
        setBusy(false);
    }
}

function render() {
    list.replaceChildren();
    if (news.length === 0) {
        const empty = document.createElement('p');
        empty.textContent = 'Новостей пока нет.';
        list.append(empty);
        return;
    }

    const ul = document.createElement('ul');
    for (const item of news) {
        const li = document.createElement('li');
        const title = document.createElement('strong');
        const cat = document.createElement('span');
        const content = document.createElement('p');
        const btn = document.createElement('button');

        cat.className = 'tag';
        cat.textContent = item.club;
        title.textContent = ' ' + item.title;
        content.textContent = item.content;

        btn.type = 'button';
        btn.textContent = 'Удалить';
        btn.disabled = busy;
        btn.addEventListener('click', () => {
            if (busy || !confirm('Удалить эту новость?')) {
                return;
            }
            run(async () => {
                const data = await request({ action: 'delete', id: item.id });
                news = news.filter((row) => String(row.id) !== String(data.deleted));
                render();
                statusEl.textContent = 'Новость удалена.';
            });
        });

        li.append(cat, title, content, btn);
        ul.append(li);
    }
    list.append(ul);
}

function loadNews() {
    return run(async () => {
        const data = await request();
        news = Array.isArray(data.news) ? data.news : [];
        csrfToken = typeof data.csrf === 'string' ? data.csrf : '';
        render();
        statusEl.textContent = `Загружено записей: ${news.length}.`;
    });
}

form.addEventListener('submit', (event) => {
    event.preventDefault();
    if (busy) {
        return;
    }
    const fields = new FormData(form);
    const payload = {
        action: 'create',
        title: fields.get('title'),
        content: fields.get('content'),
        club: fields.get('club'),
    };
    run(async () => {
        const data = await request(payload);
        news.unshift(data.item);
        render();
        form.reset();
        statusEl.textContent = 'Новость добавлена.';
    });
});

reloadBtn.addEventListener('click', loadNews);
loadNews();
