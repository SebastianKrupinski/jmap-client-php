<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Mail;

use DateTimeInterface;
use JmapClient\Enums\Mail\MailKeyword;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestParameters;

class MailParameters extends RequestParameters
{
    use MailHeaders;

    protected const HEADER_PROPERTIES = [
        'message-id' => ['messageId'],
        'in-reply-to' => ['inReplyTo'],
        'references' => ['references'],
        'date' => ['sentAt'],
        'sender' => ['sender'],
        'from' => ['from'],
        'to' => ['to'],
        'cc' => ['cc'],
        'bcc' => ['bcc'],
        'reply-to' => ['replyTo'],
        'subject' => ['subject'],
    ];

    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
    }

    public function in(string $value): static
    {
        $this->parameterStructured('mailboxIds', $value, true);
        return $this;
    }

    public function messageId(string $value): static
    {
        $this->headerRemove('Message-ID');
        $this->parameterCollection('messageId', $value);
        return $this;
    }

    public function inReplyTo(string $value): static
    {
        $this->headerRemove('In-Reply-To');
        $this->parameterCollection('inReplyTo', $value);
        return $this;
    }

    public function references(string $value): static
    {
        $this->headerRemove('References');
        $this->parameterCollection('references', $value);
        return $this;
    }

    public function received(DateTimeInterface $value): static
    {
        $this->parameter('receivedAt', RequestDate::utc($value));
        return $this;
    }

    public function sent(DateTimeInterface|null $value = null): static
    {
        $this->headerRemove('Date');
        $this->parameter('sentAt', $value === null ? null : RequestDate::offset($value));
        return $this;
    }

    public function sender(string $address, string $name = ''): static
    {
        $this->headerRemove('Sender');
        $this->parameterCollection('sender', (object) ['name' => $name, 'email' => $address]);
        return $this;
    }

    public function from(string $address, string $name = ''): static
    {
        $this->headerRemove('From');
        $this->parameterCollection('from', (object) ['name' => $name, 'email' => $address]);
        return $this;
    }

    public function to(string $address, string $name = ''): static
    {
        $this->headerRemove('To');
        $this->parameterCollection('to', (object) ['name' => $name, 'email' => $address]);
        return $this;
    }

    public function cc(string $address, string $name = ''): static
    {
        $this->headerRemove('Cc');
        $this->parameterCollection('cc', (object) ['name' => $name, 'email' => $address]);
        return $this;
    }

    public function bcc(string $address, string $name = ''): static
    {
        $this->headerRemove('Bcc');
        $this->parameterCollection('bcc', (object) ['name' => $name, 'email' => $address]);
        return $this;
    }

    public function replyTo(string $address, string $name = ''): static
    {
        $this->headerRemove('Reply-To');
        $this->parameterCollection('replyTo', (object) ['name' => $name, 'email' => $address]);
        return $this;
    }

    public function subject(string|null $value = null): static
    {
        $this->headerRemove('Subject');
        $this->parameter('subject', $value);
        return $this;
    }

    public function bodyText(string $content, string $type, ?string $id = null): static
    {
        if (empty($id)) {
            $id = uniqid();
        }

        $this->bodyPartStructure()->id($id)->type($type);
        $this->bodyPartValue($id, $content);

        return $this;
    }

    public function bodyTextPlain(string $content, ?string $id = null): static
    {
        return $this->bodyText($content, 'text/plain', $id);
    }

    public function bodyTextHtml(string $content, ?string $id = null): static
    {
        return $this->bodyText($content, 'text/html', $id);
    }

    public function bodyPartStructure(): MailPart
    {
        if (!isset($this->_parameters->bodyStructure)) {
            $this->parameter('bodyStructure', new \stdClass());
        }
        return new MailPart($this->_parameters->bodyStructure);
    }

    public function bodyPartValue(string $id, string $value, bool $isTruncated = false, bool $isEncodingProblem = false): static
    {
        $this->parameterStructured('bodyValues', $id, (object) [
            'value' => $value,
            'isTruncated' => $isTruncated,
            'isEncodingProblem' => $isEncodingProblem,
        ]);
        return $this;
    }

    public function bodyPartValues(array $value): static
    {
        $this->parameter('bodyValues', (object) $value);
        return $this;
    }

    public function attachment(array $value): MailPart
    {
        $this->parameterCollection('attachments', (object) $value);

        return new MailPart($this->_parameters->attachments[array_key_last($this->_parameters->attachments)]);
    }

    public function keywords(array|null $keywords = null): static
    {
        if ($keywords === null || $keywords === []) {
            return $this->parameter('keywords', null);
        }

        foreach ($keywords as $name => $value) {
            $this->keyword($name, $value);
        }
        return $this;
    }

    public function keyword(MailKeyword|string|null $name = null, bool $value = true): static
    {
        if ($name === null) {
            return $this->parameter('keywords', null);
        }

        $this->parameterStructured('keywords', $name instanceof MailKeyword ? $name->value : $name, $value ? true : null);
        return $this;
    }

    public function draft(bool $value = true): static
    {
        return $this->keyword(MailKeyword::Draft, $value);
    }

    public function seen(bool $value = true): static
    {
        return $this->keyword(MailKeyword::Seen, $value);
    }

    public function flagged(bool $value = true): static
    {
        return $this->keyword(MailKeyword::Flagged, $value);
    }

    public function answered(bool $value = true): static
    {
        return $this->keyword(MailKeyword::Answered, $value);
    }

    public function forwarded(bool $value = true): static
    {
        return $this->keyword(MailKeyword::Forwarded, $value);
    }

    public function phishing(bool $value = true): static
    {
        return $this->keyword(MailKeyword::Phishing, $value);
    }

    public function junk(bool $value = true): static
    {
        return $this->keyword(MailKeyword::Junk, $value);
    }

    public function notjunk(bool $value = true): static
    {
        return $this->keyword(MailKeyword::NotJunk, $value);
    }
}
