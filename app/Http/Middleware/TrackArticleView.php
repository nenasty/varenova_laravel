<?php

namespace App\Http\Middleware;

use App\Models\ArticleView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackArticleView
{
    public function handle(Request $request, Closure $next): Response
    {
        // ЛР14 — сохраняем URL просмотра статьи
        ArticleView::create([
            'url' => $request->url(),
        ]);

        return $next($request);
    }
}
