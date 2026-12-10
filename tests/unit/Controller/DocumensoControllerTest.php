<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Documenso\Tests\Unit\Controller;

use OCA\Documenso\AuditLog\Operation;
use OCA\Documenso\Controller\DocumensoController;
use OCA\Documenso\Service\DocumensoAPIService;
use OCA\Documenso\Service\UtilsService;
use OCP\EventDispatcher\IEventDispatcher;
use OCP\IConfig;
use OCP\IL10N;
use OCP\IRequest;
use OCP\IURLGenerator;
use OCP\Log\Audit\CriticalActionPerformedEvent;
use PHPUnit\Framework\MockObject\MockObject;
use Test\TestCase;

class DocumensoControllerTest extends TestCase {
	private IConfig&MockObject $config;
	private DocumensoAPIService&MockObject $apiService;
	private UtilsService&MockObject $utilsService;
	private IEventDispatcher&MockObject $eventDispatcher;
	/** @var list<CriticalActionPerformedEvent> */
	private array $events = [];
	private DocumensoController $controller;

	protected function setUp(): void {
		parent::setUp();
		$this->config = $this->createMock(IConfig::class);
		$this->apiService = $this->createMock(DocumensoAPIService::class);
		$this->utilsService = $this->createMock(UtilsService::class);
		$this->eventDispatcher = $this->createMock(IEventDispatcher::class);
		$this->eventDispatcher->method('dispatchTyped')
			->willReturnCallback(function (CriticalActionPerformedEvent $event): void {
				$this->events[] = $event;
			});
		$this->controller = new DocumensoController(
			'integration_documenso',
			$this->createMock(IRequest::class),
			$this->config,
			$this->createMock(IL10N::class),
			$this->createMock(IURLGenerator::class),
			$this->apiService,
			$this->utilsService,
			$this->eventDispatcher,
			'alice',
		);
	}

	public function testSetConfigWithTokenLogsConnectedAccount(): void {
		$this->config->method('getUserValue')->willReturn('https://documenso.example/');

		$this->controller->setConfig(['token' => 'secret-token']);

		$this->assertCount(1, $this->events);
		$this->assertEvent(Operation::AccountConnected, ['userId' => 'alice', 'url' => 'https://documenso.example/'], $this->events[0]);
		$this->assertStringNotContainsString('secret-token', json_encode($this->events[0]->getParameters()));
	}

	public function testSetConfigWithEmptyTokenLogsDisconnectedAccount(): void {
		$this->controller->setConfig(['token' => '']);

		$this->assertCount(1, $this->events);
		$this->assertEvent(Operation::AccountDisconnected, ['userId' => 'alice'], $this->events[0]);
	}

	public function testSetConfigWithoutTokenLogsNothing(): void {
		$this->controller->setConfig(['url' => 'https://documenso.example']);

		$this->assertSame([], $this->events);
	}

	public function testSignStandaloneLogsSentFile(): void {
		$this->config->method('getUserValue')->willReturn('value');
		$this->utilsService->method('userHasAccessTo')->willReturn(true);
		$this->apiService->method('emailSignStandalone')->willReturn(['documentId' => 3]);

		$this->controller->signStandalone(42, ['external@example.com'], ['bob', 'carol']);

		$this->assertCount(1, $this->events);
		$this->assertEvent(Operation::FileSentForSignature, ['fileId' => 42, 'recipientCount' => 3, 'targetUserIds' => 'bob, carol'], $this->events[0]);
	}

	public function testSignStandaloneFailureLogsNothing(): void {
		$this->config->method('getUserValue')->willReturn('value');
		$this->utilsService->method('userHasAccessTo')->willReturn(true);
		$this->apiService->method('emailSignStandalone')->willReturn(['error' => 'Bad credentials']);

		$this->controller->signStandalone(42, ['external@example.com']);

		$this->assertSame([], $this->events);
	}

	public function testDistributeLogsDocument(): void {
		$this->config->method('getUserValue')->willReturn('value');
		$this->apiService->method('distributeDocument')->willReturn(['success' => true]);

		$this->controller->distribute(7);

		$this->assertCount(1, $this->events);
		$this->assertEvent(Operation::DocumentDistributed, ['documentId' => 7], $this->events[0]);
	}

	public function testDistributeFailureLogsNothing(): void {
		$this->config->method('getUserValue')->willReturn('value');
		$this->apiService->method('distributeDocument')->willReturn(['error' => 'failed']);

		$this->controller->distribute(7);

		$this->assertSame([], $this->events);
	}

	/**
	 * @param array<string, string|int> $parameters
	 */
	private function assertEvent(Operation $operation, array $parameters, CriticalActionPerformedEvent $event): void {
		$this->assertSame($parameters, $event->getParameters());
		$this->assertSame(count($parameters), substr_count($event->getLogMessage(), '%'));
		if (method_exists($event, 'getOperation')) {
			$this->assertSame($operation->value, $event->getOperation());
		}
	}
}
