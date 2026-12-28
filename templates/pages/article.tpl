<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$article->title} — Каталог</title>
    <link rel="stylesheet" href="/assets/main.css">
</head>
<body>
<main class="home article-page">
    <a class="category-page__back-link" href="/">На главную</a>
    <article class="article-page__content">
        <h1>{$article->title}</h1>
        <img
            class="article-page__image"
            src="{$article->imageUrl|default:'/placeholder.jpeg'}"
            alt="{$article->title}"
        >
        {if $article->description !== null}
            <p class="article-page__description">{$article->description}</p>
        {/if}
        <p class="article-page__body">{$article->body}</p>
        <p class="article-page__meta">Просмотры: {$article->views}</p>
        <p class="article-page__meta">Дата публикации: {$article->publishedAt}</p>
        {if $article->categories|count > 0}
            <ul class="article-page__categories" aria-label="Категории">
                {foreach $article->categories as $category}
                    <li><a class="article-page__category" href="/categories/{$category->id}">{$category->name}</a></li>
                {/foreach}
            </ul>
        {/if}
    </article>

    {if $article->relatedArticles|count > 0}
        <section class="article-page__related" aria-labelledby="related-heading">
            <h2 id="related-heading">Похожие статьи</h2>
            <div class="article-grid">
                {foreach $article->relatedArticles as $relatedArticle}
                    {include file='components/article-card.tpl' article=$relatedArticle}
                {/foreach}
            </div>
        </section>
    {/if}
</main>
</body>
</html>
