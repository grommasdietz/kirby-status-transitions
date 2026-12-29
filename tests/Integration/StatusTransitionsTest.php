<?php

declare(strict_types = 1);

namespace GrommasDietz\StatusTransitions\Tests\Integration;

use GrommasDietz\StatusTransitions\StatusTransitions;
use GrommasDietz\StatusTransitions\Tests\TestCase;
use Kirby\Cms\Page;
use Kirby\Exception\AbilityException;

final class StatusTransitionsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->bootKirby([
            'blueprints' => [
                'pages/record' => [
                    'status' => [
                        'draft'    => ['label' => 'Draft', 'to' => 'listed'],
                        'listed'   => ['label' => 'Active', 'to' => 'unlisted'],
                        'unlisted' => ['label' => 'Archived', 'to' => ['listed']],
                    ],
                ],
                'pages/fixed' => [
                    'status' => [
                        'draft'  => ['label' => 'Draft', 'to' => false],
                        'listed' => ['label' => 'Active'],
                    ],
                ],
            ],
        ])->impersonate('kirby');
    }

    public function testStatusesOfTheBlueprint(): void
    {
        $this->assertSame(['draft', 'listed'], StatusTransitions::allowed($this->page('record', 'draft')));
        $this->assertSame(['listed', 'unlisted'], StatusTransitions::allowed($this->page('record', 'listed')));
        $this->assertSame(['listed', 'unlisted'], StatusTransitions::allowed($this->page('record', 'unlisted')));
        $this->assertSame(['draft'], StatusTransitions::allowed($this->page('fixed', 'draft')));
    }

    public function testAStatusWithoutToKeepsKirbysBehavior(): void
    {
        $this->assertNull(StatusTransitions::allowed($this->page('fixed', 'listed')));
        $this->assertNull(StatusTransitions::allowed($this->page('default', 'draft')));

        StatusTransitions::guard($this->page('fixed', 'listed'), 'draft');
        $this->addToAssertionCount(1);
    }

    public function testThePageCanKeepItsStatus(): void
    {
        StatusTransitions::guard($this->page('record', 'listed'), 'listed');
        StatusTransitions::guard($this->page('record', 'listed'), 'unlisted');
        $this->addToAssertionCount(2);
    }

    public function testOtherStatusesAreRefusedWithTheirLabels(): void
    {
        try {
            StatusTransitions::guard($this->page('record', 'listed'), 'draft');
            $this->fail('An active record must not become a draft again');
        } catch (AbilityException $exception) {
            $this->assertSame('error.grommasdietz.status-transitions.notAllowed', $exception->getKey());
            $this->assertSame(['from' => 'Active', 'to' => 'Draft'], $exception->getData());
        }
    }

    public function testTheHookAlsoGuardsChangesInCode(): void
    {
        try {
            $this->page('fixed', 'draft')->changeStatus('listed');
            $this->fail('The hook must refuse a status that `to` leaves out');
        } catch (AbilityException $exception) {
            $this->assertSame('error.grommasdietz.status-transitions.notAllowed', $exception->getKey());
        }
    }

    private function page(string $template, string $status): Page
    {
        return Page::factory([
            'slug'     => $template . '-' . $status,
            'template' => $template,
            'num'      => $status === 'listed' ? 1 : null,
            'isDraft'  => $status === 'draft',
            'content'  => ['title' => ucfirst($template)],
        ]);
    }
}
