<?php

namespace App\Mcp\Tool;

use App\Repository\CategoryRepository;
use Mcp\Capability\Attribute\McpTool;

// TP 2 : injecter CategoryRepository, déclarer le Tool et projeter les données.
// Ne pas ajouter au registre avant d'avoir une méthode fonctionnelle.
final class CategoryTool
{
    public function __construct(
        public readonly CategoryRepository $categoryRepository,
    ){}

    #[McpTool(name: 'list_categories')]
    public function listCategories(): array{
        $list= array_map(fn($category) => [
            'id' => $category->getId(),
            'name' => $category->getName(),
        ],$this->categoryRepository->findAllCategoryOrderAlphabetical());
        return $list;
    }
}
