<?php

declare(strict_types=1);

namespace Fschmtt\Keycloak\Resource;

use Fschmtt\Keycloak\Collection\CredentialCollection;
use Fschmtt\Keycloak\Collection\GroupCollection;
use Fschmtt\Keycloak\Collection\RoleCollection;
use Fschmtt\Keycloak\Collection\UserCollection;
use Fschmtt\Keycloak\Collection\UserSessionCollection;
use Fschmtt\Keycloak\Http\Command;
use Fschmtt\Keycloak\Http\Criteria;
use Fschmtt\Keycloak\Http\Method;
use Fschmtt\Keycloak\Http\Query;
use Fschmtt\Keycloak\Representation\User as UserRepresentation;
use Psr\Http\Message\ResponseInterface;

class Users extends Resource
{
    public function all(?Criteria $criteria = null, ?string $realm = null): UserCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users',
                UserCollection::class,
                [
                    'realm' => $realm,
                ],
                $criteria,
            ),
        );
    }

    public function logout(string $userId, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);

        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/users/{userId}/logout',
                Method::POST,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
            ),
        );
    }

    public function getSessions(string $userId, ?string $realm = null): UserSessionCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users/{userId}/sessions',
                UserSessionCollection::class,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
            ),
        );
    }

    public function get(string $userId, ?string $realm = null): UserRepresentation
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users/{userId}',
                UserRepresentation::class,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
            ),
        );
    }

    public function create(UserRepresentation $user, ?string $realm = null): void
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/users',
                Method::POST,
                [
                    'realm' => $realm,
                ],
                $user,
            ),
        );
    }

    public function update(string $userId, UserRepresentation $updatedUser, ?string $realm = null): void
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/users/{userId}',
                Method::PUT,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
                $updatedUser,
            ),
        );
    }

    public function delete(string $userId, ?string $realm = null): void
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/users/{userId}',
                Method::DELETE,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
            ),
        );
    }

    public function search(?Criteria $criteria = null, ?string $realm = null): UserCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users',
                UserCollection::class,
                [
                    'realm' => $realm,
                ],
                $criteria,
            ),
        );
    }

    public function count(?Criteria $criteria = null, ?string $realm = null): int
    {
        $realm = $this->getRealm($realm);

        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users/count',
                'int',
                [
                    'realm' => $realm,
                ],
                $criteria,
            ),
        );
    }

    /**
     * @param list<Criteria> $criteriaList
     * @return array<int>
     */
    public function countByCriteriaList(array $criteriaList, ?string $realm = null): array
    {
        if ([] === $criteriaList) {
            return [];
        }

        $realm = $this->getRealm($realm);
        $queries = [];

        foreach ($criteriaList as $criteria) {
            $queries[] = new Query(
                '/admin/realms/{realm}/users/count',
                'int',
                [
                    'realm' => $realm,
                ],
                $criteria,
            );
        }

        $counts = $this->queryExecutor->executeQueries($queries);

        return array_map(static fn (mixed $count): int => (int) $count, $counts);
    }

    public function joinGroup(string $userId, string $groupId, ?string $realm = null): void
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/users/{userId}/groups/{groupId}',
                Method::PUT,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                    'groupId' => $groupId,
                ],
            ),
        );
    }

    public function leaveGroup(string $userId, string $groupId, ?string $realm = null): void
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/users/{userId}/groups/{groupId}',
                Method::DELETE,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                    'groupId' => $groupId,
                ],
            ),
        );
    }

    public function retrieveGroups(string $userId, ?Criteria $criteria = null, ?string $realm = null): GroupCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users/{userId}/groups',
                GroupCollection::class,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
                $criteria,
            ),
        );
    }

    public function retrieveRealmRoles(string $userId, ?string $realm = null): RoleCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users/{userId}/role-mappings/realm',
                RoleCollection::class,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
            ),
        );
    }

    public function retrieveAvailableRealmRoles(string $userId, ?string $realm = null): RoleCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users/{userId}/role-mappings/realm/available',
                RoleCollection::class,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
            ),
        );
    }

    public function addRealmRoles(string $userId, RoleCollection $roles, ?string $realm = null): void
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/users/{userId}/role-mappings/realm',
                Method::POST,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
                $roles,
            ),
        );
    }

    public function removeRealmRoles(string $userId, RoleCollection $roles, ?string $realm = null): void
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/users/{userId}/role-mappings/realm',
                Method::DELETE,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
                $roles,
            ),
        );
    }


    /**
     * Direct (non-composite-expanded) role mappings of a user.
     *
     * @return array{realmMappings?: array<int, array<string, mixed>>, clientMappings?: array<string, array{id: string, client: string, mappings: array<int, array<string, mixed>>}>}
     */
    public function retrieveRoleMappings(string $userId, ?string $realm = null): array
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users/{userId}/role-mappings',
                'array',
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
            ),
        );
    }

    public function retrieveClientRoles(string $userId, string $clientUuid, ?string $realm = null): RoleCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users/{userId}/role-mappings/clients/{clientUuid}',
                RoleCollection::class,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                    'clientUuid' => $clientUuid,
                ],
            ),
        );
    }

    public function retrieveAvailableClientRoles(string $userId, string $clientUuid, ?string $realm = null): RoleCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users/{userId}/role-mappings/clients/{clientUuid}/available',
                RoleCollection::class,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                    'clientUuid' => $clientUuid,
                ],
            ),
        );
    }

    public function addClientRoles(string $userId, RoleCollection $roles, string $clientUuid, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/users/{userId}/role-mappings/clients/{clientUuid}',
                Method::POST,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                    'clientUuid' => $clientUuid,
                ],
                $roles,
            ),
        );
    }

    public function removeClientRoles(string $userId, RoleCollection $roles, string $clientUuid, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/users/{userId}/role-mappings/clients/{clientUuid}',
                Method::DELETE,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                    'clientUuid' => $clientUuid,
                ],
                $roles,
            ),
        );
    }

    /**
     * @param list<string>|null $actions
     */
    public function executeActionsEmail(string $userId, ?array $actions = null, ?Criteria $criteria = null, ?string $realm = null): void
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/users/{userId}/execute-actions-email',
                Method::PUT,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
                $actions,
                $criteria,
            ),
        );
    }

    public function credentials(string $userId, ?string $realm = null): CredentialCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/users/{userId}/credentials',
                CredentialCollection::class,
                [
                    'realm' => $realm,
                    'userId' => $userId,
                ],
            ),
        );
    }
}
