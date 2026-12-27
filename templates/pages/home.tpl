<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Каталог</title>
    <link rel="stylesheet" href="/assets/main.css">
</head>
<body>
<main class="home">
    <h1>Каталог</h1>
    {foreach $categories as $category}
        <section class="category" aria-labelledby="category-{$category->id}">
            <header class="category__header">
                <h2 id="category-{$category->id}">{$category->name}</h2>
                <a class="category__all-link" href="/categories/{$category->id}">Все статьи</a>
            </header>
            <div class="article-grid">
                {foreach $category->articles as $article}
                    <article class="article-card">
                    <a class="article-card__link" href="/articles/{$article->id}">
                        <img
                            class="article-card__image"
                            src="{$article->imageUrl|default:'/placeholder.jpeg'}"
                            alt="{$article->title}"
                        >
                        <h3>{$article->title}</h3>
                        <p>{$article->description|default:''}</p>
                    </a>
                    </article>
                {/foreach}
            </div>
        </section>
    {/foreach}
</main>
</body>
</html>
