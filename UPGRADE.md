# Upgrading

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

### New

- `notFound()` of get responses returns the ids the server did not find.
