<?php

namespace App\Tests\Mcp\Tool;

use App\Entity\Category;
use App\Mcp\Tool\CategoryTool;
use App\Repository\CategoryRepository;
use PHPUnit\Framework\TestCase;

final class CategoryToolTest extends TestCase
{
    public function testFindAllCategoryOrderAlphabetical( ): void
    {
        // Arrange
        $repository = $this->createMock(CategoryRepository::class);

        $repository->expects($this->once())
            ->method('findAllCategoryOrderAlphabetical')
            ->with('ASC')
            ->willReturn([ ]);

        $tool = new CategoryTool($repository);
        // Act
        $result = $tool->listCategories();
        // Assert
        $this->assertSame([],$result);
    }
}
