<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Enums\Core;

/**
 * Common data type names (RFC 8621, RFC 9425, RFC 9610, RFC 9661 and the calendars, tasks and filenode drafts),
 * types defined by other capabilities are also allowed
 */
enum DataType: string
{
    case Mailbox = 'Mailbox';
    case Thread = 'Thread';
    case Email = 'Email';
    /** Push-only type whose state changes only when new mail is delivered (RFC 8621 Section 1.5) */
    case EmailDelivery = 'EmailDelivery';
    case EmailSubmission = 'EmailSubmission';
    case Identity = 'Identity';
    case VacationResponse = 'VacationResponse';
    case Quota = 'Quota';
    case AddressBook = 'AddressBook';
    case ContactCard = 'ContactCard';
    case SieveScript = 'SieveScript';
    /** Draft, the name may change */
    case Calendar = 'Calendar';
    /** Draft, the name may change */
    case CalendarEvent = 'CalendarEvent';
    /** Draft, the name may change */
    case ParticipantIdentity = 'ParticipantIdentity';
    /** Draft, the name may change */
    case TaskList = 'TaskList';
    /** Draft, the name may change */
    case Task = 'Task';
    /** Draft, the name may change */
    case FileNode = 'FileNode';
}
