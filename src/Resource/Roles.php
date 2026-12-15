<?php

declare(strict_types=1);

namespace Fschmtt\Keycloak\Resource;

use Fschmtt\Keycloak\Collection\RoleCollection;
use Fschmtt\Keycloak\Http\Command;
use Fschmtt\Keycloak\Http\Criteria;
use Fschmtt\Keycloak\Http\Method;
use Fschmtt\Keycloak\Http\Query;
use Fschmtt\Keycloak\Representation\Role;
use Psr\Http\Message\ResponseInterface;

class Roles extends Resource
{
    public function all(?Criteria $criteria = null, ?string $realm = null): RoleCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/roles',
                RoleCollection::class,
                [
                    'realm' => $realm,
                ],
                $criteria,
            ),
        );
    }

    public function get(string $roleName, ?string $realm = null): Role
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/roles/{roleName}',
                Role::class,
                [
                    'realm' => $realm,
                    'roleName' => $roleName,
                ],
            ),
        );
    }

    public function create(Role $role, ?string $realm = null): void
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/roles',
                Method::POST,
                [
                    'realm' => $realm,
                ],
                $role,
            ),
        );
    }

    public function delete(string $roleName, ?string $realm = null): void
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/roles/{roleName}',
                Method::DELETE,
                [
                    'realm' => $realm,
                    'roleName' => $roleName,
                ],
            ),
        );
    }

    public function update(Role $role, ?string $realm = null): void
    {
        $realm = $this->getRealm($realm);
        $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/roles/{roleName}',
                Method::PUT,
                [
                    'realm' => $realm,
                    'roleName' => $role->getName(),
                ],
                $role,
            ),
        );
    }

    public function getCompositesById(string $roleId, ?string $realm = null): RoleCollection
    {
        $realm = $this->getRealm($realm);
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/roles-by-id/{role-id}/composites',
                RoleCollection::class,
                [
                    'realm' => $realm,
                    'role-id' => $roleId,
                ],
            ),
        );
    }
               
    public function getCompositesForClient(string $roleId, string $clientUuid, ?string $realm = null): RoleCollection
    {
        return $this->queryExecutor->executeQuery(
            new Query(
                '/admin/realms/{realm}/roles-by-id/{role-id}/composites/clients/{clientUuid}',
                RoleCollection::class,
                [
                    'realm' => $this->getRealm($realm),
                    'role-id' => $roleId,
                    'clientUuid' => $clientUuid,
                ],
            ),
        );
    }

    public function addComposite(string $roleId, RoleCollection $roles, ?string $realm = null): ResponseInterface
    {
        $realm = $this->getRealm($realm);
        return $this->commandExecutor->executeCommand(
            new Command(
                '/admin/realms/{realm}/roles-by-id/{role-id}/composites',
                Method::POST,
                [
                    'realm' => $realm,
                    'role-id' => $roleId,
                ],
                $roles,
            ),
        );
    }
}
