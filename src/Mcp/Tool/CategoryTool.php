<?php

namespace App\Mcp\Tool;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Mcp\Capability\Attribute\McpTool;
use Mcp\Capability\Attribute\Schema;
use Mcp\Schema\ToolAnnotations;

// TP 2 : injecter CategoryRepository, déclarer le Tool et projeter les données.
// Ne pas ajouter au registre avant d'avoir une méthode fonctionnelle.
final class CategoryTool
{
    public function __construct(
        public readonly CategoryRepository $categoryRepository,
    ){}
     /**
     * Liste les catégories disponibles dans le catalogue de livres, par ordre alphabétique.
     *
     * @return list<array{id: int|null, name: string|null}>
     */
    #[McpTool(
        name: 'list_categories',
        annotations: new ToolAnnotations(
            readOnlyHint: true,
            destructiveHint: false,
            idempotentHint:true,
            openWorldHint: false,
        ),
    )]
    #[Schema(additionalProperties: false)]
    public function listCategories(): array{
        $list= array_map(fn(Category $category) => [
            'id' => $category->getId(),
            'name' => $category->getName(),
        ],$this->categoryRepository->findAllCategoryOrderAlphabetical());
        return $list;
    }
}
