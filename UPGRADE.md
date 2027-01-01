# Upgrading

## Zero-argument request setters

**Update request builders before upgrading.** An empty call to a clearable setter now sends `null`. Response getters are unchanged.

| Previous request call | New request call |
|---|---|
| `recurrenceRule()` | `recurrenceRule(true)` |
| Contact `name()`, `speakToAs()`, `place()`, `author()` | Pass `true` to get or create the object |
| `components()`, `units()`, `byDayOfWeek()` or the same calls with `null` | Pass `true` to append |
| `clear: true` | Omit the argument |
| `clear: false` | Pass `true` to access the builder or append an entry |

Integer indexes must already exist. Index `0` selects the first entry. Invalid indexes throw `OutOfBoundsException` and `false` on an indexed builder throws `InvalidArgumentException`.

Pass all contact member IDs in one `members(...$ids)` call. Each call replaces the previous set. Empty variadic calls, including empty array spreads, now clear the property. In particular, `types()` removes the push subscription filter, so changes for all types are included. Mail `keywords([])` clears all keywords.

## From 2.x to 3.0

### Exception classes moved

The exceptions for errors the server reports are now grouped by what failed. Update your imports:

| 2.x | 3.0 |
|---|---|
| `JmapClient\Exceptions\StateMismatchException` | `JmapClient\Exceptions\Method\StateMismatchException` |
| `JmapClient\Exceptions\LimitException` | `JmapClient\Exceptions\Request\LimitException` |

> **PHP does not report a `catch` or `instanceof` on a class that does not exist, it just never matches.**
> Search your code for the old names, do not rely on an error to find them.

Moved to `JmapClient\Exceptions\Method`:

- `AccountNotFoundException`
- `AccountNotSupportedByMethodException`
- `AccountReadOnlyException`
- `AnchorNotFoundException`
- `CannotCalculateChangesException`
- `ForbiddenException`
- `FromAccountNotFoundException`
- `FromAccountNotSupportedByMethodException`
- `InvalidArgumentsException`
- `InvalidResultReferenceException`
- `RequestTooLargeException`
- `ServerFailException`
- `ServerPartialFailException`
- `ServerUnavailableException`
- `StateMismatchException`
- `TooManyChangesException`
- `UnknownMethodException`
- `UnsupportedFilterException`
- `UnsupportedSortException`

Moved to `JmapClient\Exceptions\Request`:

- `LimitException`
- `NotJsonException`
- `NotRequestException`
- `UnknownCapabilityException`

`MethodException`, `RequestException`, `TransportException`, `QueryChangedException`,
`InvalidParameterTypeException` and `ExceptionFactory` have not moved.

### Failures of single objects are typed

These methods returned the error as an array and now return a `JmapClient\Exceptions\ObjectException`.
It is returned, not thrown, and is still `null` when the object did not fail.

- `createFailure()`, `updateFailure()` and `deleteFailure()` of set, copy and import responses
- `sendFailure()` of `MailMdnSend`
- `error()` of the Sieve `ScriptValidate` response, `errorType()` and `errorDescription()` are unchanged

`createFailures()`, `updateFailures()`, `deleteFailures()` and `sendFailures()` return an array of
`ObjectException` with the same keys as before.

| 2.x | 3.0 |
|---|---|
| `$response->createFailure('k1')['type']` | `$response->createFailure('k1')->getType()` |
| `$response->createFailure('k1')['type'] ?? null` | `$response->createFailure('k1')?->getType()` |
| `$response->createFailure('k1')['description']` | `$response->createFailure('k1')->getDescription()` |
| `$response->createFailure('k1')['existingId']` | `$response->createFailure('k1')->getError()['existingId']` |
| `json_encode($response->createFailure('k1'))` | `json_encode($response->createFailure('k1')?->getError())` |

- Reading the error as an array throws an `Error`, also with `?? null`.
- `json_encode()` of the error itself gives `{}` without a warning. Use `getError()`, which returns the array the server sent.
- `getDescription()` returns an empty string when the server sent no description.
- A class that overrides one of the singular methods must change its return type to `?ObjectException`.

Each error type has its own subclass in `JmapClient\Exceptions\Object`, some with a method for the
details the server sends:

```php
use JmapClient\Exceptions\Object\AlreadyExistsException;

$error = $response->createFailure('k1');
if ($error instanceof AlreadyExistsException) {
    $id = $error->getExistingId();
}
```

### Deprecated calendar methods removed

These methods set properties that the current JMAP calendar drafts no longer define:

| Removed | Use instead |
|---|---|
| `roles()` on the participant of an event request | `role()` and `owner()` |
| `replies()` on an event request | `organizer()` |
| `participation()` on the event filter | No replacement, servers may reject the condition |

`role()` takes a single role. The `owner` role is now `owner(true)`, and both need a `calendarAddress()` on
the participant. `organizer()` takes a single calendar address instead of an array, and is
set on the event itself, not on a changed occurrence (`EventMutationParameters`).

Reading is not affected: `roles()` and `replies()` of event responses still return what older servers send.

### Parsed messages are looked up by blob id

`object()` of the `MailParse` response takes the blob id the message was parsed from instead of a position.
A position never matched, as the server returns the messages keyed by blob id.
`notFound()` and `notParsable()` list the blob ids that failed.

### `ResponseException` is an exception

The response to a call that failed is now an exception of the class for its error type, e.g.
`JmapClient\Exceptions\Method\StateMismatchException`. It is still returned by `perform()` and not thrown.

```php
$result = $client->perform([$request])->first();
if ($result instanceof StateMismatchException) {
    // synchronize again
} elseif ($result instanceof ResponseException) {
    throw $result;
}
```

Checks for `ResponseException` and its methods and constants work as before. What changed:

- `MethodException` extends `ResponseException`. Its constructor and `ExceptionFactory::fromMethodResponse()` take the response array the server sent instead of a `ResponseException`.
- `MethodException::getResponse()` returns the exception itself.
- A subclass of `ResponseException` must be compatible with `RuntimeException`, and call the parent constructor if it has its own.
- `exception()` still returns a new exception, use it when the stack trace should start where you throw it.

### Missing priorities are `null`

`priority()` of events and contact nicknames returned 0 when the server sent none and now returns `null`.

### New

- `notFound()` of get responses returns the ids the server did not find.
