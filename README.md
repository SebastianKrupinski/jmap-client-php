# JMAP PHP Client

A fully-typed JMAP (JSON Meta Application Protocol) client library for PHP.

## About

This project provides a type-safe, object-oriented PHP client library for interacting with JMAP servers. JMAP is a modern, JSON-based protocol for accessing email, calendar, and contact data, designed to be more efficient and flexible than traditional protocols like IMAP and CalDAV.

The library is built with PHP 8.1+ strict typing in mind, ensuring robust type safety and excellent IDE support throughout your codebase.

## Features

- **Broad JMAP Coverage** - Request and response types for core, mail, contacts, calendar, files, tasks, quota and sieve workflows
- **Type-Safe** - Built with PHP 8.1+ strict types for better code quality and IDE support
- **Multiple Authentication Methods** - Support for Basic auth, bearer tokens, JSON login flows, cookie-backed sessions, and custom authentication schemes
- **Session Management** - Automatic session discovery, account lookup, and capability negotiation
- **Request Bundling** - Compose related JMAP method calls into a single round trip
- **Transport Diagnostics** - Built-in request/response retention and NDJSON-style transport logging for debugging
- **Error Handling** - Comprehensive transport and JMAP-level error handling

## Requirements

- **PHP** >= 8.1
- **ext-json** - JSON extension for PHP
- A **PSR-18** HTTP client and **PSR-17** HTTP factories. The library depends
  only on the PSR interfaces (`psr/http-client`, `psr/http-factory`,
  `psr/http-message`) and is not tied to any specific implementation. When no
  client/factories are injected, an installed implementation is auto-discovered
  via [`php-http/discovery`](https://github.com/php-http/discovery).

## Installation

Install the library, plus any PSR-18 client (Guzzle is used here as an example):

```bash
composer require sebastiankrupinski/jmap-client-php guzzlehttp/guzzle
```

Or, if you're manually managing dependencies in your `composer.json`:

```json
{
    "require": {
        "sebastiankrupinski/jmap-client-php": "^2.0",
        "guzzlehttp/guzzle": "^7.0"
    }
}
```

Then run:

```bash
composer install
```

### Injecting a specific HTTP client

To use a particular PSR-18 client and PSR-17 factories (for example Nextcloud's
HTTP client so that SSRF protection, DNS pinning and proxy configuration apply),
pass them to the constructor or via setters:

```php
$client = new Client('jmap.example.com:443', $authentication, $psr18Client, $requestFactory, $streamFactory);
// or
$client->configureTransportClient($psr18Client);
$client->configureRequestFactory($requestFactory);
$client->configureStreamFactory($streamFactory);
```

> **Note:** TLS verification, proxy and HTTP version settings are configured on the
> injected client, the library does not set them per request.

## Quick Start

```php
<?php

use JmapClient\Client;
use JmapClient\Authentication\Basic;

// Create a new client
$client = new Client();

// Configure transport
$client->configureTransportMode('https');
$client->setHost('jmap.example.com:443');

// Set up authentication
$auth = new Basic('user@example.com', 'password');
$client->setAuthentication($auth);

// Connect to the JMAP server
$session = $client->connect();
echo "Connected to: " . $session->commandUrl();

// Access the default account for core operations
$account = $client->sessionAccountDefault();
if ($account !== null) {
    echo "Account ID: " . $account->id();
}
```

## Usage Examples

### Clearing single-value properties

In an update, pass `null` to a nullable setter to reset the property to its default or remove it if it has no default. Leave the setter out to keep the current value. A later call to the same setter replaces the earlier value.

```php
use JmapClient\Requests\Calendar\EventSet;

$request = new EventSet($accountId);
$request->update($eventId)
    ->label(null)
    ->descriptionContents(null)
    ->color(null)
    ->organizer(null);
```

The resulting object must still be valid. For example, only clear the organizer when no participant has a calendar address. Use `patch()` to clear individual nested properties. When creating an object or replacing a whole nested object, omit absent properties unless their type explicitly allows JSON `null`.

### Clearing collections by ID

Pass an explicit `null` in place of the entry ID to clear an entire optional collection. The method returns the parent builder so you can chain updates. A later call with an ID starts a fresh collection and returns the entry builder.

```php
$event = $request->update($eventId);
$event->participants(null)
    ->physicalLocations(null)
    ->virtualLocations(null)
    ->notifications(null)
    ->recurrenceMutations(null);

$event->physicalLocations('office')->label('Room 12');
```

This update replaces all physical locations with Room 12. It clears the other four collections. Use `update()` for whole collection replacements. A flattened `patch()` with individual entries only changes those paths.

The same convention applies to contact entries, task links, default task alerts and sharing permissions. For example, `sharees(null)` removes all shares. Required membership IDs passed to `in()` cannot be cleared this way.

### Clearing structured properties and indexed lists

Pass `clear: true` to remove an optional object or an entire indexed list and continue chaining on the parent. Calling the builder without arguments still gets or creates the object, or appends a list entry.

```php
$event->recurrenceRule(clear: true)->label('One-time meeting');
$contact->name(clear: true)->speakToAs(clear: true);
$organization->units(clear: true);
```

Clearing the recurrence rule leaves overrides untouched. To remove both, use `$event->recurrenceRule(clear: true)->recurrenceMutations(null)`. To clear only the weekday list in an existing rule, use `$event->recurrenceRule()->byDayOfWeek(clear: true)` and send a flattened `patch()`.

### Setting Up a Client with Different Authentication Methods

#### Basic Authentication

```php
use JmapClient\Client;
use JmapClient\Authentication\Basic;

$client = new Client();
$client->configureTransportMode('https');
$client->setHost('jmap.example.com:443');

// Basic authentication with username and password
$auth = new Basic('user@example.com', 'password');
$client->setAuthentication($auth);

// Connect to establish the session
$session = $client->connect();
```

#### Bearer Token Authentication

```php
use JmapClient\Client;
use JmapClient\Authentication\Bearer;

$client = new Client();
$client->configureTransportMode('https');
$client->setHost('jmap.example.com:443');

// Bearer token authentication
$auth = new Bearer('user@example.com', 'your-access-token', 1735689600);
$client->setAuthentication($auth);

$session = $client->connect();
```

### Working with Mail

#### Listing Mailboxes

```php
use JmapClient\Requests\Mail\MailboxGet;
use JmapClient\Requests\Mail\MailboxQuery;

$client = // ... (setup client from examples above)

// Get the default account for mail
$account = $client->sessionAccountDefault('mail');
if ($account === null) {
    echo "No mail account found";
    exit;
}

// Construct request to find the mailbox by name
$request = new MailboxQuery($account->id());
$request->filter()->name('Inbox');

// Execute the request
$bundle = $client->perform([$request]);
$response = $bundle->first();

// Extract the matching mailbox identifiers
$identifiers = $response->list();
if ($identifiers === []) {
    echo "Inbox mailbox not found";
    exit;
}

// Construct request for the mailbox details
$request = new MailboxGet($account->id());
$request->target($identifiers[0]);

// Execute the request
$bundle = $client->perform([$request]);

// Extract the first and only response
$response = $bundle->first();

// Extract the first object
$inbox = $response->object(0);

// Use the mailbox details
echo "Mailbox: " . $inbox->label() . "\n";
echo "Unread messages: " . ($inbox->objectsUnseen() ?? 0) . "\n";
```

#### Fetching Recent Messages from a Mailbox

```php
use JmapClient\Requests\Mail\MailGet;
use JmapClient\Requests\Mail\MailQuery;

$client = // ... (setup client and resolve $inbox from the mailbox example above)

// Get the default account for mail
$account = $client->sessionAccountDefault('mail');
if ($account === null) {
    echo "No mail account found";
    exit;
}

// Construct request to find all the messages in the inbox
$request1 = new MailQuery($account->id());
$request1->filter()->in($inbox->id());
$request1->sort()->received(false);

// Construct request to retrieve the message details
// for the all messages found in the first request 
$request2 = new MailGet($account->id());
$request2->targetFromRequest($request1, '/ids');
$request2->property('id', 'subject', 'from', 'receivedAt', 'preview', 'bodyStructure', 'bodyValues');
$request2->bodyText(true);
$request2->bodyHtml(true);
$request2->bodyTruncate(16384);

// Execute both requests in a single batch
$bundle = $client->perform([$request1, $request2]);

// Extract the second response with message details
$response = $bundle->response(1);

// Process the resulting messages
foreach ($response->objects() as $message) {
    echo "Subject: " . ($message->subject() ?? '(no subject)') . "\n";
    echo "Received: " . ($message->received()?->format('Y-m-d H:i') ?? 'unknown') . "\n";
    echo "Preview: " . ($message->bodyTextPreview() ?? 'n/a') . "\n";

    $from = $message->from();
    if (!empty($from)) {
        $author = $from[0]['name'] ?? $from[0]['email'] ?? 'unknown sender';
        echo "From: " . $author . "\n";
    }

    foreach ($message->attachments() as $attachment) {
        echo "Attachment: " . ($attachment->name() ?? $attachment->id() ?? 'unnamed') . "\n";
    }

    echo "---\n";
}
```

#### Retrieving Every Message in a Large Mailbox

Servers cap the number of ids a query returns and the number of objects a get accepts.
The `Traverser` follows the query pages and splits the gets to fit the server limits, yielding one page at a time.

```php
use JmapClient\Traversal\Traverser;
use JmapClient\Requests\Mail\MailChanges;
use JmapClient\Requests\Mail\MailGet;
use JmapClient\Requests\Mail\MailQuery;

$traverser = new Traverser($client);

$query = new MailQuery($account->id());
$query->filter()->in($inbox->id());
$get = new MailGet($account->id());
$get->property('id', 'subject');

// requests are templates, they are cloned for every call and never modified
$result = $traverser->queryAndFetch($query, $get);

foreach ($result->pages() as $messages) {
    foreach ($messages as $message) {
        echo $message->subject() . "\n";
    }
}

// object state captured before the query, use it to retrieve later changes
$state = $result->state();

$changes = $traverser->changes(new MailChanges($account->id()), $state);
foreach ($changes->pages() as $page) {
    // $page->created(), $page->updated(), $page->deleted()
}
// state after the last page, only available once every page was iterated
$state = $changes->state();
```

`query()` returns pages of ids only and `fetch()` retrieves objects for a known list of ids.
The optional `pageLimit` constructor argument caps the size of every page, e.g. `new Traverser($client, 100)`. A smaller limit on the query, or a `maxChanges` on the changes request, is kept, and gets never exceed the server `maxObjectsInGet`.
A `QueryChangedException` is thrown when the query result changes while paging, and a `MethodException` when the server rejects a call.
When the server can no longer calculate the changes since a state, `changes()` throws a `CannotCalculateChangesException` (a `MethodException`): invalidate what you hold, fetch everything again and follow the changes from the new state.
`perform()` returns the same exceptions without throwing them, see [Error Handling](#error-handling).

### Working with Contacts

#### Fetching Address Books

```php
use JmapClient\Requests\Contacts\AddressBookGet;

$client = // ... (setup client from examples above)

// Get the default account for contacts
$account = $client->sessionAccountDefault('contacts');
if ($account === null) {
    echo "No contacts account found";
    exit;
}

$accountId = $account->id();

// Construct request to fetch all address books
$request = new AddressBookGet($accountId);

// Execute the request
$bundle = $client->perform([$request]);

// Extract the response for the first request
$response = $bundle->first();

// Process the results
foreach ($response->objects() as $addressBook) {
    echo "Address Book: " . $addressBook->label() . " (ID: " . $addressBook->id() . ")\n";
}
```

#### Fetching Specific Contacts

```php
use JmapClient\Requests\Contacts\ContactGet;

// Construct request to retrieve a specific contacts by ID
$request = new ContactGet($accountId);
$request->target('contact-id-1', 'contact-id-2', 'contact-id-3');

// You can also limit properties to fetch
$request->property('id', 'uid', 'name', 'emails');

// Execute the request
$bundle = $client->perform([$request]);
$response = $bundle->first();

// Access contact properties
foreach ($response->objects() as $contact) {
    if ($contact->name() !== null) {
        echo "Name: " . ($contact->name()->full() ?? '(no name)') . "\n";
    }
    
    if ($contact->emails() !== null) {
        foreach ($contact->emails() as $email) {
            echo "  Email: " . $email->address() . " (" . ($email->type() ?? 'personal') . ")\n";
        }
    }
}
```

#### Listing All Contacts in an Address Book

```php
use JmapClient\Requests\Contacts\ContactQuery;
use JmapClient\Requests\Contacts\ContactGet;

$account = $client->sessionAccountDefault('contacts');
$accountId = $account->id();

// Construct a request to query for all contacts in a specific address book
$request1 = new ContactQuery($accountId);
// Set up filter for the address book
$request1->filter()->in('address-book-id');

// Then create a request to fetch the contact details
// using the IDs from the query result
$request2 = new ContactGet($accountId);
$request2->targetFromRequest($request1, '/ids');

// Perform both requests in a single batch
$bundle = $client->perform([$request1, $request2]);

// Get the response to the GET request (second request, index 1)
$response = $bundle->response(1);

// Process all contacts
foreach ($response->objects() as $contact) {
    echo $contact->id() . ": " . ($contact->name()?->full() ?? '(no name)') . "\n";
}
```

### Working with Tasks

Task support follows [draft-ietf-jmap-tasks-07](https://datatracker.ietf.org/doc/draft-ietf-jmap-tasks/); tasks are JSCalendar Task objects.

#### Creating a Task

```php
use JmapClient\Enums\Tasks\TaskProgress;
use JmapClient\Requests\Tasks\TaskListGet;
use JmapClient\Requests\Tasks\TaskSet;

$account = $client->sessionAccountDefault('tasks');
$accountId = $account->id();

// Find the default task list
$lists = $client->perform([new TaskListGet($accountId)])->first();
$listId = null;
foreach ($lists->objects() as $list) {
    if ($list->default()) {
        $listId = $list->id();
    }
}

// Create a task in it
$request = new TaskSet($accountId);
$request->create('new-task')
    ->in($listId)
    ->label('File taxes')
    ->due(new DateTimeImmutable('2026-12-31 17:00:00'))
    ->timezone('Europe/Berlin')
    ->progress(TaskProgress::NeedsAction);

$response = $client->perform([$request])->first();
$taskId = $response->createSuccess('new-task')['id'] ?? null;
```

#### Listing Open Tasks

```php
use JmapClient\Requests\Tasks\TaskGet;
use JmapClient\Requests\Tasks\TaskQuery;

$query = new TaskQuery($accountId);
$query->filter()->in($listId)->progress(TaskProgress::NeedsAction, TaskProgress::InProcess);
$query->sort()->due(true);

$get = new TaskGet($accountId);
$get->targetFromRequest($query, '/ids');

$bundle = $client->perform([$query, $get]);

foreach ($bundle->response(1)->objects() as $task) {
    echo $task->label() . ' due ' . $task->due()?->format('Y-m-d H:i') . "\n";
}
```

### Server Capability Detection

```php
// Check if server supports specific JMAP extensions
$supportsContacts = $client->sessionCapable('contacts');
$supportsMail = $client->sessionCapable('mail');
$supportsTasks = $client->sessionCapable('tasks');

// Get all available capabilities
$capabilities = $client->sessionCapabilities();
if ($capabilities !== null) {
    foreach ($capabilities as $capability) {
        echo "Capability: " . $capability->id() . "\n";
    }
}
```

### Quotas (RFC 9425)

```php
use JmapClient\Requests\Quota\QuotaGet;

if ($client->sessionCapable('quota')) {
    $account = $client->sessionAccountDefault('quota');
    $request = new QuotaGet($account->id());

    foreach ($client->perform([$request])->first()->objects() as $quota) {
        echo sprintf(
            "%s: %d of %d %s used\n",
            $quota->name(),
            $quota->used(),
            $quota->hardLimit(),
            $quota->resource()?->value,
        );
    }
}
```

The quota extension also supports `QuotaChanges`, `QuotaQuery`, and
`QuotaQueryChanges`. Query filters cover `name`, `scope`, `resource`, and
`type`; sorting is available for `name` and `used`.

### Read Receipts (RFC 9007)

A message asks for a read receipt with the `Disposition-Notification-To` header,
which can be set with `header()` when creating it. The receipt is sent from one
of the identities of the account.

```php
use JmapClient\Enums\Mail\MailMdnType;
use JmapClient\Requests\Mail\MailMdnSend;

if ($client->sessionCapable('mdn')) {
    $account = $client->sessionAccountDefault('mail');
    $request = new MailMdnSend($account->id());
    $request->identity($identityId);
    $request->send('r1', $messageId)->disposition(MailMdnType::Displayed);

    $result = $client->perform([$request])->first();
    if ($result->failures()) {
        echo $result->sendFailure('r1')->getType();
    }
}
```

The message is marked with the `$mdnsent` keyword once the receipt is sent, and
a second receipt for it fails with `mdnAlreadySent`. Ask the user before sending
one, as it tells the sender that the message was read. `MailMdnParse` reads
received receipts from their blobs.

`sendFailure('r1')` returns a typed exception without throwing it, e.g. an
`MdnAlreadySentException`, see [Error Handling](#error-handling).

### Sieve Scripts (RFC 9661)

Script content is stored as a blob, so it is uploaded first and then referenced
by the script.

```php
use JmapClient\Requests\Sieve\ScriptSet;
use JmapClient\Requests\Sieve\ScriptValidate;

$account = $client->sessionAccountDefault('sieve');
$script = "require [\"fileinto\"];\nif header :contains \"subject\" \"[news]\" { fileinto \"News\"; }\n";
$blobId = json_decode($client->upload($account->id(), 'application/sieve', $script), true)['blobId'];

// check the script before storing it
$validate = new ScriptValidate($account->id());
$validate->blob($blobId);
$result = $client->perform([$validate])->first();
if (!$result->valid()) {
    echo $result->errorDescription();
}

// store the script and make it the active one
$set = new ScriptSet($account->id());
$set->create('c1')->label('Filters')->blob($blobId);
$set->activate('#c1');
$client->perform([$set]);
```

The sieve extension also supports `ScriptGet`, `ScriptChanges`, `ScriptQuery`,
and `ScriptQueryChanges`. `ScriptSet::deactivate()` turns off the active
script, and an active script has to be deactivated before it can be deleted.
Query filters and sorting cover `label` and `active`.

### Session Information

```php
// Get session status
if ($client->sessionStatus()) {
    echo "Client is connected\n";
}

// Get session data
$session = $client->sessionData();
if ($session !== null) {
    echo "API URL: " . $session->commandUrl() . "\n";
    echo "Download URL: " . $session->downloadUrl() . "\n";
    echo "Upload URL: " . $session->uploadUrl() . "\n";
}

// Get all available accounts
$accounts = $client->sessionAccounts();
if ($accounts !== null) {
    foreach ($accounts as $account) {
        echo "Account: " . $account->id() . " (" . $account->name() . ")\n";
    }
}
```

## Configuration

### Transport Settings

```php
$client = new Client();

// Set transport mode (http or https)
$client->configureTransportMode('https');

// Configure host and port
$client->setHost('jmap.example.com:443');

// Set custom discovery path (if server uses non-standard JMAP endpoint)
$client->setDiscoveryPath('/.well-known/jmap');

// Set custom user agent
$client->setTransportAgent('MyApplication/1.0');
```

### Debug Logging

```php
// Enable transport logging to file for debugging
$client->configureTransportLogState(true);
$client->configureTransportLogLocation('/var/log/jmap-client.log');

// This logs all HTTP requests and responses for debugging

// You can also retain specific transport data
$client->retainTransportRequestHeader(true);
$client->retainTransportRequestBody(true);
$client->retainTransportResponseHeader(true);
$client->retainTransportResponseBody(true);

// Retrieve the logged data
$requestHeaders = $client->discloseTransportRequestHeader();
$requestBody = $client->discloseTransportRequestBody();
$responseCode = $client->discloseTransportResponseCode();
$responseHeaders = $client->discloseTransportResponseHeader();
$responseBody = $client->discloseTransportResponseBody();
```

### SSL/TLS Certificate Verification

Certificate verification is a setting of the injected PSR-18 client, for example with Guzzle:

```php
$http = new \GuzzleHttp\Client(['verify' => true]); // or a CA bundle path
$client = new Client('jmap.example.com:443', $authentication, $http);
```

## Error Handling

The exceptions changed in 3.0, see [UPGRADE.md](UPGRADE.md) when coming from 2.x.

The JMAP client returns a `ResponseException` when a JMAP-level error occurs, it does not throw it. Here's how to handle them:

```php
use JmapClient\Requests\Contacts\AddressBookGet;
use JmapClient\Responses\ResponseException;

try {
    $client = // ... (setup client)
    
    $account = $client->sessionAccountDefault('contacts');
    if ($account === null) {
        echo "No contacts account available";
        exit;
    }
    
    $request = new AddressBookGet($account->id());
    $response = $client->perform([$request]);
    
    // Get the response
    $result = $response->response(0);
    
    // Check if the response is an error
    // it is a typed exception (e.g. StateMismatchException) that was not thrown,
    // so you can throw it or act on its class
    if ($result instanceof ResponseException) {
        $errorType = $result->type(); // e.g., 'unknownMethod', 'invalidArguments'
        $errorMessage = $result->description();
        
        echo "JMAP Error: $errorType\n";
        echo "Message: $errorMessage\n";
        
        // Handle specific error types
        switch ($errorType) {
            case 'unknownMethod':
                echo "The requested method is not supported by the server\n";
                break;
            case 'invalidArguments':
                echo "Invalid arguments were provided to the request\n";
                break;
            case 'requestTooLarge':
                echo "Request payload exceeds server limits\n";
                break;
            case 'stateMismatch':
                echo "The state parameter doesn't match - you may need to re-sync\n";
                break;
        }
    } else {
        // Process successful response
        foreach ($result->objects() as $addressBook) {
            echo "Found: " . $addressBook->label() . "\n";
        }
    }
} catch (Exception $e) {
    // Handle connection or transport errors
    echo "Connection error: " . $e->getMessage() . "\n";
}
```

### Common JMAP Error Types

Every method error type RFC 8620 defines has its own `MethodException` subclass named after it in `JmapClient\Exceptions\Method` (`unknownMethod` is an `UnknownMethodException`, `stateMismatch` a `StateMismatchException` and so on), so you can catch the ones you can recover from. A type the library does not know is a plain `MethodException`. `perform()` does not throw these, as the other calls of a request may have succeeded: an error is the typed exception at its position in the bundle, for you to throw or inspect. All of them extend `ResponseException`. The `Traverser` throws them.

A call can also succeed while some of its objects fail. `createFailure()`, `updateFailure()` and `deleteFailure()` of a set, copy or import response return the error as an `ObjectException` without throwing it, and `getError()` on it returns the array the server sent. Each error type has its own subclass named after it in `JmapClient\Exceptions\Object` (`alreadyExists` is an `AlreadyExistsException`, `mailboxHasEmail` a `MailboxHasEmailException` and so on), and a type the library does not know is a plain `ObjectException`. Note that `Object\ForbiddenException` is for a single object, and `Method\ForbiddenException` for a whole call.

```php
use JmapClient\Exceptions\Object\AlreadyExistsException;

$error = $response->createFailure('new-1');
if ($error instanceof AlreadyExistsException) {
    $id = $error->getExistingId();
} elseif ($error !== null) {
    throw $error;
}
```

When the server rejects a request as a whole (RFC 8620 section 3.6.1) you get a `RequestException` subclass from `JmapClient\Exceptions\Request` for its problem type: `UnknownCapabilityException`, `NotJsonException`, `NotRequestException` or `LimitException`, whose `getLimit()` names the limit exceeded (e.g. `maxCallsInRequest`). `getProblem()` returns the problem details the server sent. Any other HTTP error, such as a failed authentication, is a plain `RequestException`.

- **unknownMethod** - The JMAP method is not supported by the server
- **invalidArguments** - The request contains invalid parameters  
- **requestTooLarge** - The request payload exceeds server size limits
- **unsupportedFilter** - The filter criteria is not supported
- **stateMismatch** - The state parameter doesn't match the current server state
- **cannotCalculateChanges** - The server can no longer calculate the changes since the state given; fetch everything again
- **forbidden** - The authenticated user does not have permission
- **accountNotFound** - The specified account was not found
- **serverUnavailable** - The server is temporarily unavailable

## Contributing

Contributions are welcome! Please ensure that:

1. Code is properly type-hinted
2. Changes include appropriate documentation

For local validation, the most useful project scripts are:

```bash
composer test:unit
composer test:integration
composer cs:check
```

## License

This project is licensed under the GNU Affero General Public License v3.0 (AGPL-3.0-only). See the [LICENSE](LICENSE) file for details.

## Author

**Sebastian Krupinski**
- Email: krupinski01@gmail.com
- GitHub: [SebastianKrupinski](https://github.com/SebastianKrupinski/)

## Support

For issues, questions, or contributions, please visit the [project repository](https://github.com/SebastianKrupinski/jmap-client-php).

---

**Note:** This library implements the JMAP specification as defined at https://jmap.io/
