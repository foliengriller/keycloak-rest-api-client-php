<?php

declare(strict_types=1);

namespace Fschmtt\Keycloak\Test\Unit\Resource;

use Fschmtt\Keycloak\Collection\ClientCollection;
use Fschmtt\Keycloak\Collection\RoleCollection;
use Fschmtt\Keycloak\Collection\UserSessionCollection;
use Fschmtt\Keycloak\Http\Command;
use Fschmtt\Keycloak\Http\CommandExecutor;
use Fschmtt\Keycloak\Http\Method;
use Fschmtt\Keycloak\Http\Query;
use Fschmtt\Keycloak\Http\QueryExecutor;
use Fschmtt\Keycloak\Representation\Client as ClientRepresentation;
use Fschmtt\Keycloak\Representation\Credential;
use Fschmtt\Keycloak\Representation\ProtocolMapper;
use Fschmtt\Keycloak\Representation\Role;
use Fschmtt\Keycloak\Resource\Clients;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;

#[CoversClass(Clients::class)]
class ClientsTest extends TestCase
{
    public function testGetAllClients(): void
    {
        $query = new Query(
            '/admin/realms/{realm}/clients',
            ClientCollection::class,
            [
                'realm' => 'test-realm',
            ],
        );

        $clientCollection = new ClientCollection([
            new ClientRepresentation(clientId: 'test-client-1'),
            new ClientRepresentation(clientId: 'test-client-2'),
        ]);

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($clientCollection);

        $clients = new Clients(
            $this->createMock(CommandExecutor::class),
            $queryExecutor,
        );

        static::assertSame(
            $clientCollection,
            $clients->all('test-realm'),
        );
    }

    public function testGetClient(): void
    {
        $query = new Query(
            '/admin/realms/{realm}/clients/{clientUuid}',
            ClientRepresentation::class,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
            ],
        );

        $client = new ClientRepresentation(clientId: 'test-client-1');

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($client);

        $clients = new Clients(
            $this->createMock(CommandExecutor::class),
            $queryExecutor,
        );

        static::assertSame(
            $client,
            $clients->get('test-realm', 'test-client'),
        );
    }

    public function testUpdateClient(): void
    {
        $updatedClient = new ClientRepresentation(clientId: 'updated-client', id: 'uuid');
        $updatedClientId = $updatedClient->getId();

        static::assertIsString($updatedClientId);

        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}',
            Method::PUT,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
            ],
            $updatedClient,
        );

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command);

        $query = new Query(
            '/admin/realms/{realm}/clients/{clientUuid}',
            ClientRepresentation::class,
            [
                'realm' => 'test-realm',
                'clientUuid' => $updatedClientId,
            ],
        );

        $client = new ClientRepresentation(clientId: 'updated-client');

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($client);

        $clients = new Clients(
            $commandExecutor,
            $queryExecutor,
        );

        static::assertSame(
            $client,
            $clients->update('test-realm', 'test-client', $updatedClient),
        );
    }

    public function testImportClient(): void
    {
        $importedClient = new ClientRepresentation(clientId: 'imported-client', id: 'uuid');
        $importedClientId = $importedClient->getId();

        static::assertIsString($importedClientId);

        $command = new Command(
            '/admin/realms/{realm}/clients',
            Method::POST,
            [
                'realm' => 'test-realm',
            ],
            $importedClient,
        );

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command);

        $query = new Query(
            '/admin/realms/{realm}/clients/{clientUuid}',
            ClientRepresentation::class,
            [
                'realm' => 'test-realm',
                'clientUuid' => $importedClientId,
            ],
        );

        $client = new ClientRepresentation(clientId: 'updated-client');

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($client);

        $clients = new Clients(
            $commandExecutor,
            $queryExecutor,
        );

        static::assertSame(
            $client,
            $clients->import('test-realm', $importedClient),
        );
    }

    public function testDeleteClient(): void
    {
        $deletedClient = new ClientRepresentation(clientId: 'deleted-client', id: 'uuid');
        $deletedClientId = $deletedClient->getId();

        static::assertIsString($deletedClientId);

        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}',
            Method::DELETE,
            [
                'realm' => 'test-realm',
                'clientUuid' => $deletedClientId,
            ],
        );

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command);

        $clients = new Clients(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
        );

        $clients->delete('test-realm', $deletedClientId);
    }

    public function testGetUserSessions(): void
    {
        $client = new ClientRepresentation(id: 'test-client');
        $clientId = $client->getId();

        static::assertIsString($clientId);

        $query = new Query(
            '/admin/realms/{realm}/clients/{clientUuid}/user-sessions',
            UserSessionCollection::class,
            [
                'realm' => 'test-realm',
                'clientUuid' => $clientId,
            ],
        );

        $userSessions = new UserSessionCollection();

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($userSessions);

        $clients = new Clients(
            $this->createMock(CommandExecutor::class),
            $queryExecutor,
        );

        static::assertSame(
            $userSessions,
            $clients->getUserSessions('test-realm', $clientId),
        );
    }

    public function testGetClientSecret(): void
    {
        $client = new ClientRepresentation(id: 'test-client');
        $clientUuid = $client->getId();

        static::assertIsString($clientUuid);

        $credential = new Credential();

        $query = new Query(
            '/admin/realms/{realm}/clients/{clientUuid}/client-secret',
            Credential::class,
            [
                'realm' => 'test-realm',
                'clientUuid' => $clientUuid,
            ],
        );

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($credential);

        $clients = new Clients(
            $this->createMock(CommandExecutor::class),
            $queryExecutor,
        );

        static::assertSame(
            $credential,
            $clients->getClientSecret('test-realm', $clientUuid),
        );
    }

    public function testRemoveDefaultClientScope(): void
    {
        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}/default-client-scopes/{clientScopeId}',
            Method::DELETE,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
                'clientScopeId' => 'test-scope',
            ],
        );

        $response = $this->createMock(ResponseInterface::class);

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command)
            ->willReturn($response);

        $clients = new Clients(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'default-realm',
        );

        static::assertSame(
            $response,
            $clients->removeDefaultClientScope('test-client', 'test-scope', 'test-realm'),
        );
    }

    public function testAddOptionalClientScope(): void
    {
        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}/optional-client-scopes/{clientScopeId}',
            Method::PUT,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
                'clientScopeId' => 'test-scope',
            ],
        );

        $response = $this->createMock(ResponseInterface::class);

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command)
            ->willReturn($response);

        $clients = new Clients(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'test-realm',
        );

        static::assertSame(
            $response,
            $clients->addOptionalClientScope('test-client', 'test-scope'),
        );
    }

    public function testRemoveOptionalClientScope(): void
    {
        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}/optional-client-scopes/{clientScopeId}',
            Method::DELETE,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
                'clientScopeId' => 'test-scope',
            ],
        );

        $response = $this->createMock(ResponseInterface::class);

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command)
            ->willReturn($response);

        $clients = new Clients(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'default-realm',
        );

        static::assertSame(
            $response,
            $clients->removeOptionalClientScope('test-client', 'test-scope', 'test-realm'),
        );
    }

    public function testAddProtocolMapper(): void
    {
        $protocolMapper = new ProtocolMapper(name: 'audience', protocol: 'openid-connect', protocolMapper: 'oidc-audience-mapper');

        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}/protocol-mappers/models',
            Method::POST,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
            ],
            $protocolMapper,
        );

        $response = $this->createMock(ResponseInterface::class);

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command)
            ->willReturn($response);

        $clients = new Clients(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'default-realm',
        );

        static::assertSame(
            $response,
            $clients->addProtocolMapper('test-client', $protocolMapper, 'test-realm'),
        );
    }

    public function testUpdateProtocolMapper(): void
    {
        $protocolMapper = new ProtocolMapper(id: 'test-mapper', name: 'audience', protocol: 'openid-connect', protocolMapper: 'oidc-audience-mapper');

        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}/protocol-mappers/models/{mapperId}',
            Method::PUT,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
                'mapperId' => 'test-mapper',
            ],
            $protocolMapper,
        );

        $response = $this->createMock(ResponseInterface::class);

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command)
            ->willReturn($response);

        $clients = new Clients(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'default-realm',
        );

        static::assertSame(
            $response,
            $clients->updateProtocolMapper('test-client', $protocolMapper, 'test-realm'),
        );
    }

    public function testDeleteProtocolMapper(): void
    {
        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}/protocol-mappers/models/{mapperId}',
            Method::DELETE,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
                'mapperId' => 'test-mapper',
            ],
        );

        $response = $this->createMock(ResponseInterface::class);

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command)
            ->willReturn($response);

        $clients = new Clients(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'default-realm',
        );

        static::assertSame(
            $response,
            $clients->deleteProtocolMapper('test-client', 'test-mapper', 'test-realm'),
        );
    }

    public function testGetScopeMappings(): void
    {
        $query = new Query(
            '/admin/realms/{realm}/clients/{clientUuid}/scope-mappings',
            'array',
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
            ],
        );

        $result = ['realmMappings' => [['id' => 'uuid', 'name' => 'some-name']]];

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($result);

        $clients = new Clients(
            $this->createMock(CommandExecutor::class),
            $queryExecutor,
            'default-realm',
        );

        static::assertSame(
            $result,
            $clients->getScopeMappings('test-client', 'test-realm'),
        );
    }

    public function testAddRealmScopeMappings(): void
    {
        $roles = new RoleCollection([new Role(id: 'uuid', name: 'some-name')]);

        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}/scope-mappings/realm',
            Method::POST,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
            ],
            $roles,
        );

        $response = $this->createMock(ResponseInterface::class);

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command)
            ->willReturn($response);

        $clients = new Clients(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'default-realm',
        );

        static::assertSame(
            $response,
            $clients->addRealmScopeMappings('test-client', $roles, 'test-realm'),
        );
    }

    public function testRemoveRealmScopeMappings(): void
    {
        $roles = new RoleCollection([new Role(id: 'uuid', name: 'some-name')]);

        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}/scope-mappings/realm',
            Method::DELETE,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
            ],
            $roles,
        );

        $response = $this->createMock(ResponseInterface::class);

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command)
            ->willReturn($response);

        $clients = new Clients(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'default-realm',
        );

        static::assertSame(
            $response,
            $clients->removeRealmScopeMappings('test-client', $roles, 'test-realm'),
        );
    }

    public function testAddClientScopeMappings(): void
    {
        $roles = new RoleCollection([new Role(id: 'uuid', name: 'some-name')]);

        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}/scope-mappings/clients/{roleClientUuid}',
            Method::POST,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
                'roleClientUuid' => 'role-client',
            ],
            $roles,
        );

        $response = $this->createMock(ResponseInterface::class);

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command)
            ->willReturn($response);

        $clients = new Clients(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'default-realm',
        );

        static::assertSame(
            $response,
            $clients->addClientScopeMappings('test-client', 'role-client', $roles, 'test-realm'),
        );
    }

    public function testRemoveClientScopeMappings(): void
    {
        $roles = new RoleCollection([new Role(id: 'uuid', name: 'some-name')]);

        $command = new Command(
            '/admin/realms/{realm}/clients/{clientUuid}/scope-mappings/clients/{roleClientUuid}',
            Method::DELETE,
            [
                'realm' => 'test-realm',
                'clientUuid' => 'test-client',
                'roleClientUuid' => 'role-client',
            ],
            $roles,
        );

        $response = $this->createMock(ResponseInterface::class);

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command)
            ->willReturn($response);

        $clients = new Clients(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'default-realm',
        );

        static::assertSame(
            $response,
            $clients->removeClientScopeMappings('test-client', 'role-client', $roles, 'test-realm'),
        );
    }

    public function testGetSessionStats(): void
    {
        $query = new Query(
            '/admin/realms/{realm}/client-session-stats',
            'array',
            [
                'realm' => 'test-realm',
            ],
        );

        $sessionStats = [
            ['clientId' => 'test-client-1', 'active' => '2'],
        ];

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($sessionStats);

        $clients = new Clients(
            $this->createMock(CommandExecutor::class),
            $queryExecutor,
            'test-realm',
        );

        static::assertSame(
            $sessionStats,
            $clients->getSessionStats(realm: 'test-realm'),
        );
    }
}
