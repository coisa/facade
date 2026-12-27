<?php

declare(strict_types=1);

/**
 * This file is part of coisa/facade.
 *
 * This source file is subject to the license that is bundled
 * with this source code in the file LICENSE.
 *
 * @link      https://github.com/coisa/facade
 * @copyright Copyright (c) 2022-2026 Felipe Sayão Lobato Abreu <github@mentor.dev.br>
 * @license   https://opensource.org/licenses/MIT MIT License
 */

namespace CoiSA\Facade;

use InvalidArgumentException;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\TestCase;
use stdClass;

/**
 * @internal
 *
 * @covers \CoiSA\Facade\Facade
 * @covers \CoiSA\Facade\FacadeTrait
 */
final class FacadeTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function testForwardsMagicAndExplicitCallsToTheProvidedObject(): void
    {
        FixtureFacade::mock(new class {
            public function greet(string $value): string
            {
                return 'synthetic:' . $value;
            }
        });

        self::assertSame('synthetic:first', FixtureFacade::greet('first'));
        self::assertSame('synthetic:second', FixtureFacade::call('greet', 'second'));
    }

    public function testCreatesAMockeryHandlerForAValidFacade(): void
    {
        $mock = Facade::mock(FixtureFacade::class);
        $mock->shouldReceive('greet')->once()->with('fixture')->andReturn('mocked');

        self::assertInstanceOf(MockInterface::class, $mock);
        self::assertSame('mocked', FixtureFacade::greet('fixture'));
    }

    public function testRejectsAClassThatIsNotAFacade(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Facade::mock(stdClass::class);
    }
}

final class FixtureFacade extends AbstractFacade {}
