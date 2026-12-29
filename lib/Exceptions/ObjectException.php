<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions;

/**
 * Error for a single object of a method call that otherwise succeeded (RFC 8620 section 5.3)
 */
class ObjectException extends \RuntimeException
{
    // applicable to any object (RFC 8620 sections 5.3 and 5.4)

    /**
     * The object, or one it refers to, cannot be found
     */
    public const NOT_FOUND = 'notFound';

    /**
     * The action would violate an access control list or other permissions policy
     */
    public const FORBIDDEN = 'forbidden';

    /**
     * The action would exceed a server limit on the number or total size of objects
     */
    public const OVER_QUOTA = 'overQuota';

    /**
     * The object would exceed the maximum size the server allows
     */
    public const TOO_LARGE = 'tooLarge';

    /**
     * Too many objects were created recently, it may work if tried again later
     */
    public const RATE_LIMIT = 'rateLimit';

    /**
     * The object given is invalid in some way
     */
    public const INVALID_PROPERTIES = 'invalidProperties';

    /**
     * There is exactly one object of this type, it cannot be created or destroyed
     */
    public const SINGLETON = 'singleton';

    /**
     * The update was ignored as the object is destroyed in the same call
     */
    public const WILL_DESTROY = 'willDestroy';

    /**
     * The patch given to update the object is not valid
     */
    public const INVALID_PATCH = 'invalidPatch';

    /**
     * The server forbids duplicates and the object already exists
     */
    public const ALREADY_EXISTS = 'alreadyExists';

    // mail (RFC 8621 sections 2.5, 4.6 and 7.5)

    /**
     * The user is not allowed to send from the given address
     */
    public const FORBIDDEN_FROM = 'forbiddenFrom';

    /**
     * The mailbox still has a child mailbox
     */
    public const MAILBOX_HAS_CHILD = 'mailboxHasChild';

    /**
     * The mailbox still has messages and their removal was not requested
     */
    public const MAILBOX_HAS_EMAIL = 'mailboxHasEmail';

    /**
     * A blob the object refers to does not exist
     */
    public const BLOB_NOT_FOUND = 'blobNotFound';

    /**
     * The message would exceed the maximum number of keywords
     */
    public const TOO_MANY_KEYWORDS = 'tooManyKeywords';

    /**
     * The message would exceed the maximum number of mailboxes
     */
    public const TOO_MANY_MAILBOXES = 'tooManyMailboxes';

    /**
     * The message to send is invalid in some way
     */
    public const INVALID_EMAIL = 'invalidEmail';

    /**
     * The envelope has more recipients than the server allows
     */
    public const TOO_MANY_RECIPIENTS = 'tooManyRecipients';

    /**
     * The envelope has no recipients
     */
    public const NO_RECIPIENTS = 'noRecipients';

    /**
     * The envelope has a recipient that is not a valid address
     */
    public const INVALID_RECIPIENTS = 'invalidRecipients';

    /**
     * The user is not allowed to send with the given envelope from address
     */
    public const FORBIDDEN_MAIL_FROM = 'forbiddenMailFrom';

    /**
     * The user is not allowed to send at all right now
     */
    public const FORBIDDEN_TO_SEND = 'forbiddenToSend';

    /**
     * The submission can no longer be canceled
     */
    public const CANNOT_UNSEND = 'cannotUnsend';

    // sieve scripts (RFC 9661 section 2.4)

    /**
     * The script is not valid or requires an extension the server does not support
     */
    public const INVALID_SIEVE = 'invalidSieve';

    /**
     * The script is active and cannot be destroyed
     */
    public const SIEVE_IS_ACTIVE = 'sieveIsActive';

    // contacts (RFC 9610 section 2.3)

    /**
     * The address book still has contacts and their removal was not requested
     */
    public const ADDRESS_BOOK_HAS_CONTENTS = 'addressBookHasContents';

    // calendars (draft-ietf-jmap-calendars)

    /**
     * The calendar still has events and their removal was not requested
     */
    public const CALENDAR_HAS_EVENT = 'calendarHasEvent';

    /**
     * The server cannot send scheduling messages to one of the recipients
     */
    public const NO_SUPPORTED_SCHEDULE_METHODS = 'noSupportedScheduleMethods';

    // files (draft-ietf-jmap-filenode)

    /**
     * The node still has children and their removal was not requested
     */
    public const NODE_HAS_CHILDREN = 'nodeHasChildren';

    // tasks (draft-ietf-jmap-tasks)

    /**
     * The task list still has tasks and their removal was not requested
     */
    public const TASK_LIST_HAS_TASK = 'taskListHasTask';

    // read receipts (RFC 9007 section 2.1)

    /**
     * A receipt was already sent for the message
     */
    public const MDN_ALREADY_SENT = 'mdnAlreadySent';

    /**
     * @param array<string, mixed> $error SetError object the server sent
     */
    public function __construct(
        private array $error,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($this->getType() . ': ' . $this->getDescription(), 0, $previous);
    }

    /**
     * @return array<string, mixed> SetError object the server sent
     */
    public function getError(): array
    {
        return $this->error;
    }

    /**
     * Error type, one of the constants of this class or a type the library does not know
     */
    public function getType(): string
    {
        return $this->error['type'] ?? '';
    }

    public function getDescription(): string
    {
        return $this->error['description'] ?? '';
    }
}
