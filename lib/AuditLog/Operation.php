<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Documenso\AuditLog;

/**
 * Admin audit log operations of the app.
 */
enum Operation: string {
	case AccountConnected = 'integration_documenso.account.connected';
	case AccountDisconnected = 'integration_documenso.account.disconnected';
	case FileSentForSignature = 'integration_documenso.file.sent_for_signature';
	case DocumentDistributed = 'integration_documenso.document.distributed';
}
