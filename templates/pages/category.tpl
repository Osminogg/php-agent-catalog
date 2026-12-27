<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$categoryPage->name} — Каталог</title>
    <link rel="stylesheet" href="/assets/main.css">
</head>
<body>
<main class="home">
    <a class="category-page__back-link" href="/">На главную</a>
    <header class="category-page__header">
        <h1>{$categoryPage->name}</h1>
        {if $categoryPage->description !== null}
            <p>{$categoryPage->description}</p>
        {/if}
    </header>

    <form class="category-page__sorting" method="get" action="/categories/{$categoryPage->id}">
        <label for="sort">Сортировать по</label>
        <select id="sort" name="sort">
            <option value="date" {if $categoryPage->sort == 'date'}selected{/if}>Дате публикации</option>
            <option value="views" {if $categoryPage->sort == 'views'}selected{/if}>Просмотрам</option>
        </select>
        <label for="direction">Порядок</label>
        <select id="direction" name="direction">
            <option value="desc" {if $categoryPage->direction == 'desc'}selected{/if}>По убыванию</option>
            <option value="asc" {if $categoryPage->direction == 'asc'}selected{/if}>По возрастанию</option>
        </select>
        <button type="submit">Применить</button>
    </form>

    {if $categoryPage->articles|count > 0}
        <div class="article-grid">
            {foreach $categoryPage->articles as $article}
                <article class="article-card">
                    <a class="article-card__link" href="/articles/{$article->id}">
                        <img
                            class="article-card__image"
                            src="{$article->imageUrl|default:'/placeholder.jpeg'}"
                            alt="{$article->title}"
                        >
                        <h2>{$article->title}</h2>
                        <p>{$article->description|default:''}</p>
                    </a>
                    <p class="article-card__meta">Просмотры: {$article->views}</p>
                    <p class="article-card__meta">Дата публикации: {$article->publishedAt}</p>
                </article>
            {/foreach}
        </div>
    {else}
        <p>В этой категории пока нет активных статей.</p>
    {/if}

    {if $categoryPage->totalPages > 1}
        <nav class="category-page__pagination" aria-label="Пагинация">
            {if $categoryPage->currentPage > 1}
                <a href="/categories/{$categoryPage->id}?sort={$categoryPage->sort}&amp;direction={$categoryPage->direction}&amp;page={$categoryPage->currentPage - 1}">Назад</a>
            {/if}
            <span>Страница {$categoryPage->currentPage} из {$categoryPage->totalPages}</span>
            {if $categoryPage->currentPage < $categoryPage->totalPages}
                <a href="/categories/{$categoryPage->id}?sort={$categoryPage->sort}&amp;direction={$categoryPage->direction}&amp;page={$categoryPage->currentPage + 1}">Далее</a>
            {/if}
        </nav>
    {/if}
</main>
</body>
</html>
