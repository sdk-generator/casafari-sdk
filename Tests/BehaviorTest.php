<?php
declare(strict_types=1);

namespace CasafariSDK\Tests;

use \CasafariSDK\Api\{ApiV1ReferencesLocationsByCoordinatesApi, ApiV1ReferencesTypesApi, LoginApi};
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{ApiReferenceLocationV1, ApiTypesV1, UserManagementLoginRequestSchema};
use \CasafariSDK\Middlewares\{EchoMiddleware, LogMiddleware};
use \CasafariSDK\Query\ApiGetV1ReferencesLocationsByCoordinatesQuery;
use \GuzzleHttp\Psr7\Response;
use \InvalidArgumentException;
use \PHPUnit\Framework\TestCase;
use \Psr\Http\Message\{RequestInterface, ResponseInterface};
use \SDKClient\Authentication\{Bearer, Security};
use \SDKClient\Authentication\OAuth2\ClientCredentials;
use \SDKClient\Hooks;
use \SDKClient\Transport\Transport;
use \SDKRuntime\{ApiException, Connector};
use \SDKRuntime\Models\ValidationException;
use \SDKRuntime\Request\Headers;

final class BehaviorTest extends TestCase
{
    private const string TYPES = '[{"types":[],"types_with_countries":[]}]';

    /** @var list<RequestInterface> */
    private array $requests = [];

    private function transport(string $body, int $status = 200): Transport
    {
        $response = new Response($status, ['Content-Type' => 'application/json'], $body);
        return new class($response, $this->requests) implements Transport {
            public function __construct(private Response $response, private array &$requests) {}

            public function send(RequestInterface $request, bool $stream = false): ResponseInterface
            {
                $this->requests[] = $request;
                return $this->response;
            }
        };
    }

    private function connector(
        string $body = self::TYPES,
        int $status = 200,
        ?Security $security = new Security(['HTTPBearer' => new Bearer('TEST_TOKEN')]),
        ?LogMiddleware $logger = null,
    ): Connector {
        return new Connector(
            CasafariSDK::SERVERS[0]['url'],
            http_errors: true,
            headers: new Headers(['Accept' => 'application/json']),
            transport: $this->transport($body, $status),
            middleware: $logger ? [$logger->beforeRequest(...)] : [],
            hooks: $logger ? new Hooks(afterResponse: $logger->afterResponse(...)) : null,
            security: $security,
        );
    }

    public function testACallGoesToTheProductionServerWithTheBearerTokenAndComesBackTyped(): void
    {
        $types = ApiV1ReferencesTypesApi::get($this->connector());

        $request = $this->requests[0];
        self::assertSame('GET', $request->getMethod());
        self::assertSame('https://api.casafari.com/api/v1/references/types', (string) $request->getUri());
        self::assertSame('Bearer TEST_TOKEN', $request->getHeaderLine('Authorization'));
        self::assertSame('application/json', $request->getHeaderLine('Accept'));
        self::assertCount(1, $types);
        self::assertInstanceOf(ApiTypesV1::class, $types[0]);
    }

    public function testTheStaticFacadeUsesTheConfiguredClient(): void
    {
        CasafariSDK::connect($this->connector());
        $types = ApiV1ReferencesTypesApi::get();
        self::assertCount(1, $this->requests);
        self::assertCount(1, $types);
    }

    public function testTheOauthClientCredentialsFlowFetchesATokenAndSendsIt(): void
    {
        $oauth = new ClientCredentials(
            'https://api.casafari.com/oauth/token',
            'the-id',
            'the-secret',
            scopes: ['api'],
            transport: $this->transport('{"access_token":"OAUTH_TOKEN","token_type":"Bearer","expires_in":1800}'),
        );
        $security = new Security(['OAuth2ClientCredentials' => new Bearer($oauth)]);
        ApiV1ReferencesTypesApi::get($this->connector(security: $security));

        self::assertCount(2, $this->requests);
        [$token, $call] = $this->requests;
        self::assertSame('POST', $token->getMethod());
        self::assertSame('https://api.casafari.com/oauth/token', (string) $token->getUri());
        self::assertSame('Basic ' . base64_encode('the-id:the-secret'), $token->getHeaderLine('Authorization'));
        parse_str((string) $token->getBody(), $form);
        self::assertSame(['grant_type' => 'client_credentials', 'scope' => 'api'], $form);
        self::assertSame('Bearer OAUTH_TOKEN', $call->getHeaderLine('Authorization'));
    }

    public function testWithoutCredentialsNothingIsSent(): void
    {
        $connector = $this->connector(security: null);
        try {
            ApiV1ReferencesTypesApi::get($connector);
            self::fail('A call that needs credentials must not be sent without them.');
        } catch (InvalidArgumentException) {
            self::assertSame([], $this->requests);
        }
    }

    public function testLoginIsOpenAndSendsTheJsonBody(): void
    {
        $this->expectOutputString('>>> Request: POST https://api.casafari.com/login' . PHP_EOL . '<<< Response: 200' . PHP_EOL);
        $connector = $this->connector('{"access_token":"a","refresh_token":"r"}', security: null, logger: new EchoMiddleware());
        $login = new UserManagementLoginRequestSchema();
        $login->email = 'ada@example.com';
        $login->password = 'secret';

        $token = LoginApi::post($login, $connector);

        $request = $this->requests[0];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://api.casafari.com/login', (string) $request->getUri());
        self::assertFalse($request->hasHeader('Authorization'));
        self::assertEquals((object) ['email' => 'ada@example.com', 'password' => 'secret'], json_decode((string) $request->getBody()));
        self::assertSame('a', $token->access_token);
        self::assertSame('r', $token->refresh_token);
    }

    public function testQueryParametersAreSerializedAndCheckedBeforeSending(): void
    {
        $connector = $this->connector('{"administrative_level":"city","location_id":7,"locations_structure":[],"name":"Barcelona","parent_id":3}');
        $params = new ApiGetV1ReferencesLocationsByCoordinatesQuery(['latitude' => 41.3874, 'longitude' => 2.1686]);
        $location = ApiV1ReferencesLocationsByCoordinatesApi::get($params, $connector);

        parse_str($this->requests[0]->getUri()->getQuery(), $query);
        self::assertSame(['latitude' => '41.3874', 'longitude' => '2.1686'], $query);
        self::assertInstanceOf(ApiReferenceLocationV1::class, $location);
        self::assertSame('Barcelona', $location->name);

        $params->latitude = 91.0;
        try {
            ApiV1ReferencesLocationsByCoordinatesApi::get($params, $connector);
            self::fail('A latitude outside -90..90 must be refused before transport.');
        } catch (ValidationException $error) {
            self::assertSame('latitude', $error->field);
            self::assertSame('maxValue', $error->rule);
            self::assertCount(1, $this->requests);
        }
    }

    public function testAnHttpErrorIsAnApiExceptionWithTheRawResponse(): void
    {
        try {
            ApiV1ReferencesTypesApi::get($this->connector('{"detail":"Unauthorized"}', 401));
            self::fail('A 401 must throw.');
        } catch (ApiException $error) {
            self::assertSame(401, $error->getCode());
            self::assertStringContainsString('Unauthorized', (string) $error->response->getBody());
            self::assertSame('Unauthorized', $error->error->detail);
        }
    }

    public function testAnUnknownFieldInAnAnswerIsIgnored(): void
    {
        $connector = $this->connector('[{"types":[],"types_with_countries":[],"added_by_the_server":1}]');
        $types = ApiV1ReferencesTypesApi::get($connector);
        self::assertCount(1, $types);
        self::assertFalse(property_exists($types[0], 'added_by_the_server'));
    }

    public function testAMissingResponseFieldIsCheckedOnlyWhenBuildingAnOutgoingPayload(): void
    {
        $types = ApiV1ReferencesTypesApi::get($this->connector('[{"types":[]}]'));
        self::assertCount(1, $types);
        self::assertFalse(isset($types[0]->types_with_countries));

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('types_with_countries');
        $types[0]->payload();
    }

    public function testAnUndecodableSuccessResponseKeepsTheRawResponse(): void
    {
        $body = '{"types":[]}';
        try {
            ApiV1ReferencesTypesApi::get($this->connector($body));
            self::fail('A JSON object cannot be decoded into a typed list.');
        } catch (ApiException $error) {
            self::assertSame(200, $error->getCode());
            self::assertNotNull($error->getPrevious());
            self::assertSame($body, (string) $error->response->getBody());
        }
    }

    public function testMiddlewaresSeeRequestsAndResponses(): void
    {
        $this->expectOutputString('>>> Request: GET https://api.casafari.com/api/v1/references/types' . PHP_EOL . '<<< Response: 200' . PHP_EOL);
        ApiV1ReferencesTypesApi::get($this->connector(logger: new EchoMiddleware()));
    }

    public function testLogMiddlewareWritesToTheErrorLogWithoutTheToken(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'casafari-log');
        $previous = ini_set('error_log', $file);
        try {
            ApiV1ReferencesTypesApi::get($this->connector(logger: new LogMiddleware()));
            $log = (string) file_get_contents($file);
        } finally {
            ini_set('error_log', $previous === false ? '' : $previous);
            unlink($file);
        }
        self::assertStringContainsString('>>> Request: GET', $log);
        self::assertStringContainsString('<<< Response: 200', $log);
        self::assertStringNotContainsString('TEST_TOKEN', $log);
    }

    public function testTheSourceIsExactlyWhatTheContractGenerates(): void
    {
        exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/../bin/regenerate.php') . ' --check 2>&1', $output, $status);
        self::assertSame(0, $status, implode("\n", $output));
    }
}
