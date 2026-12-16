<?php

declare(strict_types=1);

namespace Fschmtt\Keycloak\Resource;

use Fschmtt\Keycloak\Collection\ClientCollection;
use Fschmtt\Keycloak\Collection\RoleCollection;
use Fschmtt\Keycloak\Collection\UserSessionCollection;
use Fschmtt\Keycloak\Collection\UserCollection;
use Fschmtt\Keycloak\Http\Command;
use Fschmtt\Keycloak\Http\Criteria;
use Fschmtt\Keycloak\Http\Method;
use Fschmtt\Keycloak\Http\Query;
use Fschmtt\Keycloak\Representation\Client as ClientRepresentation;
use Fschmtt\Keycloak\Representation\Credential;
use Fschmtt\Keycloak\Representation\ProtocolMapper;
use Fschmtt\Keycloak\Representation\Role;
use Fschmtt\Keycloak\Representation\User;
use Psr\Http\Message\ResponseInterface;

class Clients extends Resource
{
    public function all(?Criteria $criteria = null, ?string $realm = null): ClientCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/clients',
                ClientCollection::class,
                [
                    'realm' => $realm,
                ],
                $criteria,
            ),
        );
    }

    public function get(string $clientUuid, ?string $realm = null): ClientRepresentation
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/clients/{clientUuid}',
                ClientRepresentation::class,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                ],
            ),
        );
    }

    public function create(ClientRepresentation $client, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients',
                Method::POST,
                [
                    'realm' => $realm,
                ],
                $client,
            ),
        );
    }

    public function import(ClientRepresentation $client, ?string $realm = null): ClientRepresentation
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients',
                Method::POST,
                [
                    'realm' => $realm,
                ],
                $client,
            ),
        );

        return $this->get($realm, $client->getId());
    }

    public function update(string $clientUuid, ClientRepresentation $updatedClient, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients/{clientUuid}',
                Method::PUT,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                ],
                $updatedClient,
            ),
        );
    }

    public function delete(string $clientUuid, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients/{clientUuid}',
                Method::DELETE,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                ],
            ),
        );
    }

    /**
     * @return list<array{id: string, clientId: string, active: int|string}>
     */
    public function getSessionStats(?string $realm = null): array
    {
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/client-session-stats',
                'array',
                [
                    'realm' => $this->getRealm($realm),
                ],
            ),
        );
    }

    public function getUserSessions(string $clientUuid, ?Criteria $criteria = null, ?string $realm = null): UserSessionCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/clients/{clientUuid}/user-sessions',
                UserSessionCollection::class,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                ],
                $criteria,
            ),
        );
    }

    public function getClientSecret(string $clientUuid, ?string $realm = null): Credential
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/clients/{clientUuid}/client-secret',
                Credential::class,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                ],
            ),
        );
    }

    public function getClientRoles(string $clientUuid, ?string $realm = null): RoleCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/clients/{clientUuid}/roles',
                RoleCollection::class,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                ],
            ),
        );
    }

    public function getClientRoleMembers(string $clientUuid, string $roleName, ?string $realm = null): UserCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/clients/{clientUuid}/roles/{roleName}/users',
                UserCollection::class,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                    'roleName' => $roleName,
                ],
            ),
        );
    }

    public function getServiceAccountUser(string $clientUuid, ?string $realm = null): User
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/clients/{clientUuid}/service-account-user',
                User::class,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                ],
            ),
        );
    }

    public function addDefaultClientScope(string $clientUuid, string $clientScopeId, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients/{clientUuid}/default-client-scopes/{clientScopeId}',
                Method::PUT,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                    'clientScopeId' => $clientScopeId,
                ],
            ),
        );
    }

    public function removeDefaultClientScope(string $clientUuid, string $clientScopeId, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients/{clientUuid}/default-client-scopes/{clientScopeId}',
                Method::DELETE,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                    'clientScopeId' => $clientScopeId,
                ],
            ),
        );
    }

    public function addOptionalClientScope(string $clientUuid, string $clientScopeId, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients/{clientUuid}/optional-client-scopes/{clientScopeId}',
                Method::PUT,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                    'clientScopeId' => $clientScopeId,
                ],
            ),
        );
    }

    public function removeOptionalClientScope(string $clientUuid, string $clientScopeId, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients/{clientUuid}/optional-client-scopes/{clientScopeId}',
                Method::DELETE,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                    'clientScopeId' => $clientScopeId,
                ],
            ),
        );
    }

    public function addProtocolMapper(string $clientUuid, ProtocolMapper $protocolMapper, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients/{clientUuid}/protocol-mappers/models',
                Method::POST,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                ],
                $protocolMapper,
            ),
        );
    }

    public function updateProtocolMapper(string $clientUuid, ProtocolMapper $protocolMapper, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients/{clientUuid}/protocol-mappers/models/{mapperId}',
                Method::PUT,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                    'mapperId' => $protocolMapper->getId(),
                ],
                $protocolMapper,
            ),
        );
    }

    public function deleteProtocolMapper(string $clientUuid, string $mapperId, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients/{clientUuid}/protocol-mappers/models/{mapperId}',
                Method::DELETE,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                    'mapperId' => $mapperId,
                ],
            ),
        );
    }

    /**
     * Role scope mappings of the client (the "Scope" tab of the dedicated client scope).
     *
     * @return array{realmMappings?: array<int, array<string, mixed>>, clientMappings?: array<string, array{id: string, client: string, mappings: array<int, array<string, mixed>>}>}
     */
    public function getScopeMappings(string $clientUuid, ?string $realm = null): array
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/clients/{clientUuid}/scope-mappings',
                'array',
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                ],
            ),
        );
    }

    public function addRealmScopeMappings(string $clientUuid, RoleCollection $roles, ?string $realm = null): ResponseInterface
    {
        return $this->executeScopeMappingCommand('/admin/realms/{realm}/clients/{clientUuid}/scope-mappings/realm', Method::POST, $clientUuid, null, $roles, $realm);
    }

    public function removeRealmScopeMappings(string $clientUuid, RoleCollection $roles, ?string $realm = null): ResponseInterface
    {
        return $this->executeScopeMappingCommand('/admin/realms/{realm}/clients/{clientUuid}/scope-mappings/realm', Method::DELETE, $clientUuid, null, $roles, $realm);
    }

    public function addClientScopeMappings(string $clientUuid, string $roleClientUuid, RoleCollection $roles, ?string $realm = null): ResponseInterface
    {
        return $this->executeScopeMappingCommand('/admin/realms/{realm}/clients/{clientUuid}/scope-mappings/clients/{roleClientUuid}', Method::POST, $clientUuid, $roleClientUuid, $roles, $realm);
    }

    public function removeClientScopeMappings(string $clientUuid, string $roleClientUuid, RoleCollection $roles, ?string $realm = null): ResponseInterface
    {
        return $this->executeScopeMappingCommand('/admin/realms/{realm}/clients/{clientUuid}/scope-mappings/clients/{roleClientUuid}', Method::DELETE, $clientUuid, $roleClientUuid, $roles, $realm);
    }

    private function executeScopeMappingCommand(string $path, Method $method, string $clientUuid, ?string $roleClientUuid, RoleCollection $roles, ?string $realm): ResponseInterface
    {
        $parameters = [
            'realm' => $this->getRealm($realm),
            'clientUuid' => $clientUuid,
        ];
        if (null !== $roleClientUuid) {
            $parameters['roleClientUuid'] = $roleClientUuid;
        }

        return $this->commandExecutor->executeCommand(new Command($path, $method, $parameters, $roles));
    }

    public function createClientRole(string $clientUuid, Role $role, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients/{clientUuid}/roles',
                Method::POST,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                ],
                $role,
            ),
        );
    }

    public function deleteClientRole(string $clientUuid, string $roleName, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/clients/{clientUuid}/roles/{roleName}',
                Method::DELETE,
                [
                    'realm' => $realm,
                    'clientUuid' => $clientUuid,
                    'roleName' => $roleName,
                ],
            ),
        );
    }
}
