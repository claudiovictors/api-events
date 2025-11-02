<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Categorie;
use Slenix\Http\Message\Request;
use Slenix\Http\Message\Response;

class CategoryController
{
    /**
     * Retorna todas as categorias registradas (apenas id e name)
     * 
     * Endpoint: GET /api/categories
     * 
     * @param \Slenix\Http\Message\Request $request
     * @param \Slenix\Http\Message\Response $response
     * @return void
     */
    public function index(Request $request, Response $response)
    {
        $categories = Categorie::select(['id', 'name'])->getArray();

        if (empty($categories)) {
            return $response->status(404)->json([
                'status' => 'warning',
                'message' => 'No categories found.'
            ]);
        }

        return $response->json([
            'status' => 'success',
            'count' => count($categories),
            'categories' => $categories
        ]);
    }

    /**
     * Retorna uma categoria específica com seus eventos
     * 
     * Endpoint: GET /api/category/{category_id}
     * 
     * @param \Slenix\Http\Message\Request $request
     * @param \Slenix\Http\Message\Response $response
     * @param array $params
     * @return void
     */
    public function show(Request $request, Response $response, array $params)
    {
        $categoryId = $params['category_id'];

        $category = Categorie::with('events')->find($categoryId);

        if (!$category) {
            return $response->status(404)->json([
                'status' => 'error',
                'message' => 'Category not found.'
            ]);
        }

        return $response->json([
            'status' => 'success',
            'category' => $category->toArray()
        ]);
    }
}