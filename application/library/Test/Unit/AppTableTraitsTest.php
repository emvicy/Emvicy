<?php

namespace Test\Unit;

use App\Table\Group;
use App\Table\Queue;
use App\Table\TraitAppTableGroup;
use App\Table\TraitAppTableQueue;
use App\Table\TraitAppTableUser;
use App\Table\User;
use PHPUnit\Framework\TestCase;

class AppTableTraitsTest extends TestCase
{
    public function testPropertiesActivateTheirMatchingTables(): void
    {
        $subject = new AppTableTraitsTestSubject();
        self::assertInstanceOf(Group::class, $subject->oAppTableGroup);
        self::assertInstanceOf(Queue::class, $subject->oAppTableQueue);
        self::assertInstanceOf(User::class, $subject->oAppTableUser);
        self::assertSame(['oAppTableGroup', 'oAppTableQueue', 'oAppTableUser'], $subject->activated);
    }
}

class AppTableTraitsTestSubject
{
    use TraitAppTableGroup;
    use TraitAppTableQueue;
    use TraitAppTableUser;

    /** @var list<string> */
    public array $activated = [];

    /**
     * @return ($property is 'oAppTableGroup' ? Group : ($property is 'oAppTableQueue' ? Queue : User))
     */
    protected function activate(string $property): object
    {
        $this->activated[] = $property;
        return match ($property) {
            'oAppTableGroup' => new class extends Group {
                public function __construct() {}
                public function __destruct() {}
            },
            'oAppTableQueue' => new class extends Queue {
                public function __construct() {}
                public function __destruct() {}
            },
            'oAppTableUser' => new class extends User {
                public function __construct() {}
                public function __destruct() {}
            },
            default => throw new \InvalidArgumentException($property),
        };
    }
}
