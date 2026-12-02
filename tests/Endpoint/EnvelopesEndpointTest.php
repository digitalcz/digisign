<?php

declare(strict_types=1);

namespace DigitalCz\DigiSign\Endpoint;

/**
 * @covers \DigitalCz\DigiSign\Endpoint\EnvelopesEndpoint
 */
class EnvelopesEndpointTest extends EndpointTestCase
{
    public function testChildren(): void
    {
        self::assertDefaultEndpointPath(self::endpoint()->documents('foo'), '/api/envelopes/foo/documents');
        self::assertDefaultEndpointPath(self::endpoint()->recipients('foo'), '/api/envelopes/foo/recipients');
        self::assertDefaultEndpointPath(self::endpoint()->tags('foo'), '/api/envelopes/foo/tags');
        self::assertDefaultEndpointPath(self::endpoint()->notifications('foo'), '/api/envelopes/foo/notifications');
        self::assertDefaultEndpointPath(self::endpoint()->labels('foo'), '/api/envelopes/foo/labels');
        self::assertDefaultEndpointPath(
            self::endpoint()->timestampRenewals('foo'),
            '/api/envelopes/foo/timestamp-renewals',
        );
    }

    public function testCRUD(): void
    {
        self::assertCrudRequests(self::endpoint(), '/api/envelopes');
    }

    public function testListWithoutHal(): void
    {
        self::endpoint()->list(['foo' => 'bar'], false, false);
        self::assertLastRequest('GET', '/api/envelopes?foo=bar&_actions=false&_links=false');

        self::endpoint()->list([], false);
        self::assertLastRequest('GET', '/api/envelopes?_actions=false');

        self::endpoint()->list(['foo' => 'bar']);
        self::assertLastRequest('GET', '/api/envelopes?foo=bar');
    }

    public function testFlagsPassedBothInQueryAndArguments(): void
    {
        self::endpoint()->list(['_actions' => 'false', '_links' => 'false', 'foo' => 'bar'], false, false);
        self::assertLastRequest('GET', '/api/envelopes?_actions=false&_links=false&foo=bar');

        // an explicit query value is kept as-is, the argument does not duplicate or override it
        self::endpoint()->list(['_actions' => 'false']);
        self::assertLastRequest('GET', '/api/envelopes?_actions=false');

        self::endpoint()->list(['_actions' => 'true'], false);
        self::assertLastRequest('GET', '/api/envelopes?_actions=true');
    }

    public function testCancel(): void
    {
        self::endpoint()->cancel('foo', ['foo' => 'bar']);
        self::assertLastRequest('POST', '/api/envelopes/foo/cancel', ['foo' => 'bar']);
    }

    public function testCount(): void
    {
        self::endpoint()->count();
        self::assertLastRequest('GET', '/api/envelopes/count');
    }

    public function testDownload(): void
    {
        self::endpoint()->download('foo', ['foo' => 'bar']);
        self::assertLastRequest('GET', '/api/envelopes/foo/download?foo=bar');
    }

    public function testEmbedEdit(): void
    {
        self::endpoint()->embedEdit('foo', ['foo' => 'bar']);
        self::assertLastRequest('POST', '/api/envelopes/foo/embed/edit', ['foo' => 'bar']);
    }

    public function testEmbedSigning(): void
    {
        self::endpoint()->embedSigning('foo', ['foo' => 'bar']);
        self::assertLastRequest('POST', '/api/envelopes/foo/embed/signing', ['foo' => 'bar']);
    }

    public function testExtend(): void
    {
        self::endpoint()->extend('foo', ['foo' => 'bar']);
        self::assertLastRequest('PUT', '/api/envelopes/foo/extend', ['foo' => 'bar']);
    }

    public function testSend(): void
    {
        self::endpoint()->send('foo');
        self::assertLastRequest('POST', '/api/envelopes/foo/send');
    }

    public function testResend(): void
    {
        self::endpoint()->resend('foo');
        self::assertLastRequest('POST', '/api/envelopes/foo/resend');
    }

    public function testTemplate(): void
    {
        self::endpoint()->template('foo');
        self::assertLastRequest('GET', '/api/envelopes/foo/template');
    }

    public function testClone(): void
    {
        self::endpoint()->clone('foo');
        self::assertLastRequest('POST', '/api/envelopes/foo/clone');
    }

    public function testDiscard(): void
    {
        self::endpoint()->discard('foo', ['foo' => 'bar']);
        self::assertLastRequest('POST', '/api/envelopes/foo/discard');
    }

    public function testAnonymize(): void
    {
        self::endpoint()->anonymize('foo', ['foo' => 'bar']);
        self::assertLastRequest('POST', '/api/envelopes/foo/anonymize');
    }

    public function testValidate(): void
    {
        self::endpoint()->validate('foo');
        self::assertLastRequest('GET', '/api/envelopes/foo/validate');
    }

    public function testRestore(): void
    {
        self::endpoint()->restore('foo');
        self::assertLastRequest('POST', '/api/envelopes/foo/restore');
    }

    public function testStartCorrection(): void
    {
        self::endpoint()->startCorrection('foo');
        self::assertLastRequest('POST', '/api/envelopes/foo/start-correction');
    }

    public function testFinishCorrection(): void
    {
        self::endpoint()->finishCorrection('foo', ['foo' => 'bar']);
        self::assertLastRequest('POST', '/api/envelopes/foo/finish-correction', ['foo' => 'bar']);
    }

    protected static function endpoint(): EnvelopesEndpoint
    {
        return self::dgs()->envelopes();
    }
}
